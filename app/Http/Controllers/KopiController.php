<?php

namespace App\Http\Controllers;

use App\Models\JenisKopi;
use App\Models\Kopi;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class KopiController extends Controller
{
    public function index(Request $request)
    {
        $data = Kopi::with('jenisKopi')
            ->when($request->q, fn ($q, $s) => $q->where(fn ($w) => $w->where('nama', 'like', "%$s%")->orWhere('kode', 'like', "%$s%")))
            ->when($request->jenis, fn ($q, $j) => $q->where('jenis_kopi_id', $j))
            ->orderBy('kode')->paginate(10)->withQueryString();

        $jenis = JenisKopi::orderBy('nama')->get();

        return view('kopi.index', compact('data', 'jenis'));
    }

    public function create()
    {
        return view('kopi.form', ['item' => new Kopi(['satuan' => 'cup', 'stok_minimum' => 5]), 'jenis' => JenisKopi::orderBy('nama')->get()]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $data['stok'] = $data['stok'] ?? 0;
        Kopi::create($data);

        return redirect()->route('kopi.index')->with('success', 'Data kopi berhasil ditambahkan.');
    }

    public function edit(Kopi $kopi)
    {
        return view('kopi.form', ['item' => $kopi, 'jenis' => JenisKopi::orderBy('nama')->get()]);
    }

    public function update(Request $request, Kopi $kopi)
    {
        $data = $this->validated($request, $kopi->id);
        unset($data['stok']); // stok diubah lewat menu Stok Masuk / transaksi
        $kopi->update($data);

        return redirect()->route('kopi.index')->with('success', 'Data kopi berhasil diperbarui.');
    }

    public function destroy(Kopi $kopi)
    {
        if ($kopi->penjualanDetail()->exists()) {
            return back()->with('error', 'Kopi tidak bisa dihapus karena sudah ada di transaksi penjualan.');
        }

        $kopi->delete();

        return back()->with('success', 'Data kopi berhasil dihapus.');
    }

    private function validated(Request $request, $id = null): array
    {
        return $request->validate([
            'jenis_kopi_id' => 'required|exists:jenis_kopi,id',
            'kode' => ['required', 'max:20', Rule::unique('kopi', 'kode')->ignore($id)],
            'nama' => 'required|max:150',
            'satuan' => 'required|max:20',
            'harga' => 'required|numeric|min:0',
            'stok' => 'nullable|integer|min:0',
            'stok_minimum' => 'required|integer|min:0',
            'keterangan' => 'nullable|max:1000',
        ], [], [
            'jenis_kopi_id' => 'jenis kopi',
        ]);
    }
}
