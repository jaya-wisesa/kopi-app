<?php

namespace App\Http\Controllers;

use App\Models\Kopi;
use App\Models\Penjualan;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class PenjualanController extends Controller
{
    public function index(Request $request)
    {
        $data = Penjualan::with('kasir')->withCount('detail')
            ->when($request->q, fn ($q, $s) => $q->where(fn ($w) => $w->where('no_transaksi', 'like', "%$s%")->orWhere('nama_pelanggan', 'like', "%$s%")))
            ->when($request->tanggal, fn ($q, $t) => $q->whereDate('tanggal', $t))
            ->latest('tanggal')->paginate(10)->withQueryString();

        return view('penjualan.index', compact('data'));
    }

    public function create()
    {
        // Price list: semua kopi beserta harga & stok
        $kopi = Kopi::with('jenisKopi')->orderBy('nama')->get();
        $noTransaksi = Penjualan::generateNoTransaksi();

        // Data untuk JavaScript (harga otomatis terisi dari price list)
        $kopiJs = $kopi->map(fn ($k) => [
            'id' => $k->id, 'kode' => $k->kode, 'nama' => $k->nama,
            'harga' => (float) $k->harga, 'stok' => $k->stok, 'satuan' => $k->satuan,
        ])->values();

        return view('penjualan.create', compact('kopi', 'noTransaksi', 'kopiJs'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_pelanggan' => 'nullable|max:100',
            'catatan' => 'nullable|max:255',
            'bayar' => 'required|numeric|min:0',
            'items' => 'required|array|min:1',
            'items.*.kopi_id' => 'required|exists:kopi,id',
            'items.*.qty' => 'required|integer|min:1',
        ], [
            'items.required' => 'Minimal harus ada 1 item kopi.',
        ]);

        $penjualan = DB::transaction(function () use ($request) {
            // Gabungkan item yang sama
            $items = collect($request->items)
                ->groupBy('kopi_id')
                ->map(fn ($rows, $id) => ['kopi_id' => (int) $id, 'qty' => $rows->sum('qty')]);

            $kopiList = Kopi::whereIn('id', $items->keys())->lockForUpdate()->get()->keyBy('id');

            $grandTotal = 0;
            $totalItem = 0;
            $detail = [];

            foreach ($items as $item) {
                $kopi = $kopiList[$item['kopi_id']];

                if ($kopi->stok < $item['qty']) {
                    throw ValidationException::withMessages([
                        'items' => "Stok {$kopi->nama} tidak cukup (sisa {$kopi->stok}).",
                    ]);
                }

                // Harga diambil dari price list (master kopi), bukan dari input user
                $subtotal = $kopi->harga * $item['qty'];
                $grandTotal += $subtotal;
                $totalItem += $item['qty'];

                $detail[] = [
                    'kopi_id' => $kopi->id,
                    'qty' => $item['qty'],
                    'harga' => $kopi->harga,
                    'subtotal' => $subtotal,
                ];

                $kopi->decrement('stok', $item['qty']);
            }

            if ($request->bayar < $grandTotal) {
                throw ValidationException::withMessages([
                    'bayar' => 'Jumlah bayar kurang dari grand total (Rp ' . number_format($grandTotal, 0, ',', '.') . ').',
                ]);
            }

            $penjualan = Penjualan::create([
                'no_transaksi' => Penjualan::generateNoTransaksi(),
                'tanggal' => now(),
                'user_id' => $request->user()->id,
                'nama_pelanggan' => $request->nama_pelanggan,
                'catatan' => $request->catatan,
                'total_item' => $totalItem,
                'grand_total' => $grandTotal,
                'bayar' => $request->bayar,
                'kembali' => $request->bayar - $grandTotal,
            ]);

            $penjualan->detail()->createMany($detail);

            return $penjualan;
        });

        return redirect()->route('penjualan.show', $penjualan)
            ->with('success', "Transaksi {$penjualan->no_transaksi} berhasil disimpan.")
            ->with('saved', true);
    }

    public function show(Penjualan $penjualan)
    {
        $penjualan->load(['kasir', 'detail.kopi.jenisKopi']);

        return view('penjualan.show', compact('penjualan'));
    }

    public function struk(Penjualan $penjualan)
    {
        $penjualan->load(['kasir', 'detail.kopi']);

        $pdf = Pdf::loadView('penjualan.struk-pdf', compact('penjualan'))
            ->setPaper([0, 0, 226.77, 600], 'portrait'); // lebar 80mm

        return $pdf->stream("struk-{$penjualan->no_transaksi}.pdf");
    }

    public function destroy(Penjualan $penjualan)
    {
        DB::transaction(function () use ($penjualan) {
            // Kembalikan stok
            foreach ($penjualan->detail as $d) {
                Kopi::whereKey($d->kopi_id)->increment('stok', $d->qty);
            }
            $penjualan->delete();
        });

        return redirect()->route('penjualan.index')->with('success', 'Transaksi dibatalkan dan stok dikembalikan.');
    }
}
