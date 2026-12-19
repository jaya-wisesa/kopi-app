<?php

namespace App\Http\Controllers;

use App\Models\Kopi;
use App\Models\StokMasuk;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class StokController extends Controller
{
    public function index(Request $request)
    {
        $kopi = Kopi::with('jenisKopi')->orderBy('nama')->get();

        $riwayat = StokMasuk::with(['kopi', 'user'])
            ->latest('tanggal')->latest('id')
            ->paginate(10)->withQueryString();

        return view('stok.index', compact('kopi', 'riwayat'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'kopi_id' => 'required|exists:kopi,id',
            'tanggal' => 'required|date',
            'qty' => 'required|integer|min:1',
            'keterangan' => 'nullable|max:255',
        ], [], ['kopi_id' => 'kopi']);

        DB::transaction(function () use ($data, $request) {
            StokMasuk::create($data + ['user_id' => $request->user()->id]);
            Kopi::whereKey($data['kopi_id'])->increment('stok', $data['qty']);
        });

        return back()->with('success', 'Stok berhasil ditambahkan.');
    }

    public function destroy(StokMasuk $stok)
    {
        $kopi = $stok->kopi;

        if ($kopi->stok < $stok->qty) {
            return back()->with('error', 'Tidak bisa dihapus: stok saat ini lebih kecil dari qty stok masuk (sudah terjual).');
        }

        DB::transaction(function () use ($stok, $kopi) {
            $kopi->decrement('stok', $stok->qty);
            $stok->delete();
        });

        return back()->with('success', 'Riwayat stok masuk dihapus dan stok dikembalikan.');
    }
}
