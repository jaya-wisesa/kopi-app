<?php

namespace App\Http\Controllers;

use App\Models\JenisKopi;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class JenisKopiController extends Controller
{
    public function index(Request $request)
    {
        $data = JenisKopi::withCount('kopi')
            ->when($request->q, fn ($q, $s) => $q->where('nama', 'like', "%$s%")->orWhere('kode', 'like', "%$s%"))
            ->orderBy('kode')->paginate(10)->withQueryString();

        return view('jenis-kopi.index', compact('data'));
    }

    public function create()
    {
        return view('jenis-kopi.form', ['item' => new JenisKopi()]);
    }

    public function store(Request $request)
    {
        JenisKopi::create($this->validated($request));

        return redirect()->route('jenis-kopi.index')->with('success', 'Jenis kopi berhasil ditambahkan.');
    }

    public function edit(JenisKopi $jenis_kopi)
    {
        return view('jenis-kopi.form', ['item' => $jenis_kopi]);
    }

    public function update(Request $request, JenisKopi $jenis_kopi)
    {
        $jenis_kopi->update($this->validated($request, $jenis_kopi->id));

        return redirect()->route('jenis-kopi.index')->with('success', 'Jenis kopi berhasil diperbarui.');
    }

    public function destroy(JenisKopi $jenis_kopi)
    {
        if ($jenis_kopi->kopi()->exists()) {
            return back()->with('error', 'Jenis kopi tidak bisa dihapus karena masih dipakai oleh data produk kopi.');
        }

        $jenis_kopi->delete();

        return back()->with('success', 'Jenis kopi berhasil dihapus.');
    }

    private function validated(Request $request, $id = null): array
    {
        return $request->validate([
            'kode' => ['required', 'max:10', Rule::unique('jenis_kopi', 'kode')->ignore($id)],
            'nama' => 'required|max:100',
            'deskripsi' => 'nullable|max:1000',
        ]);
    }
}
