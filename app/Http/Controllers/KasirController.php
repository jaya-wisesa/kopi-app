<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class KasirController extends Controller
{
    public function index(Request $request)
    {
        $data = User::withCount('penjualan')
            ->when($request->q, fn ($q, $s) => $q->where(fn ($w) => $w->where('name', 'like', "%$s%")->orWhere('username', 'like', "%$s%")))
            ->orderBy('role')->orderBy('name')->paginate(10)->withQueryString();

        return view('kasir.index', compact('data'));
    }

    public function create(Request $request)
    {
        $item = new User(['role' => 'kasir', 'is_active' => true]);
        $sumber = null;

        // Duplikat: isi form dari data user lain (username, email, password tetap kosong)
        if ($request->filled('duplikat')) {
            $sumber = User::find($request->duplikat);
            if ($sumber) {
                $item = new User([
                    'name' => $sumber->name . ' (Salinan)',
                    'no_hp' => $sumber->no_hp,
                    'role' => $sumber->role,
                    'is_active' => $sumber->is_active,
                ]);
            }
        }

        return view('kasir.form', compact('item', 'sumber'));
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        User::create($data);

        return redirect()->route('kasir.index')->with('success', 'Data kasir berhasil ditambahkan.');
    }

    public function edit(User $kasir)
    {
        return view('kasir.form', ['item' => $kasir]);
    }

    public function update(Request $request, User $kasir)
    {
        $data = $this->validated($request, $kasir->id);

        if (empty($data['password'])) {
            unset($data['password']);
        }

        // Jangan sampai admin menonaktifkan / menurunkan role dirinya sendiri
        if ($kasir->id === $request->user()->id) {
            $data['role'] = 'admin';
            $data['is_active'] = true;
        }

        $kasir->update($data);

        return redirect()->route('kasir.index')->with('success', 'Data kasir berhasil diperbarui.');
    }

    public function destroy(Request $request, User $kasir)
    {
        if ($kasir->id === $request->user()->id) {
            return back()->with('error', 'Anda tidak bisa menghapus akun sendiri.');
        }

        if ($kasir->penjualan()->exists()) {
            return back()->with('error', 'Kasir sudah punya transaksi. Nonaktifkan saja akunnya.');
        }

        $kasir->delete();

        return back()->with('success', 'Data kasir berhasil dihapus.');
    }

    private function validated(Request $request, $id = null): array
    {
        $data = $request->validate([
            'name' => ['required', 'max:100', Rule::unique('users', 'name')->ignore($id)],
            'username' => ['required', 'alpha_dash', 'max:50', Rule::unique('users', 'username')->ignore($id)],
            'email' => ['required', 'email', 'max:100', Rule::unique('users', 'email')->ignore($id)],
            'no_hp' => 'nullable|max:20',
            'role' => 'required|in:admin,kasir',
            'password' => [$id ? 'nullable' : 'required', 'min:6', 'confirmed'],
        ], [
            'name.unique' => 'Nama ini sudah dipakai user lain, gunakan nama berbeda.',
            'username.unique' => 'Username ini sudah dipakai, gunakan username lain.',
            'email.unique' => 'Email ini sudah terdaftar, gunakan email lain.',
        ], ['name' => 'nama']);

        $data['is_active'] = $request->boolean('is_active');

        return $data;
    }
}