@extends('layouts.app')
@section('title', $item->exists ? 'Edit Kasir' : 'Tambah Kasir')

@section('content')
<h4 class="page-title mb-3">{{ $item->exists ? 'Edit' : (isset($sumber) && $sumber ? 'Duplikat' : 'Tambah') }} Data Kasir</h4>
@if (isset($sumber) && $sumber)
    <div class="alert alert-info" style="max-width: 800px">
        <i class="bi bi-copy me-1"></i> Menduplikat data <b>{{ $sumber->name }}</b>. Isi <b>username, email, dan password</b> baru, lalu simpan.
    </div>
@endif
<div class="card" style="max-width: 800px">
    <div class="card-body">
        <form method="POST" action="{{ $item->exists ? route('kasir.update', $item) : route('kasir.store') }}">
            @csrf
            @if ($item->exists) @method('PUT') @endif
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
                    <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $item->name) }}" required>
                    @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label">Username <span class="text-danger">*</span></label>
                    <input type="text" name="username" class="form-control @error('username') is-invalid @enderror" value="{{ old('username', $item->username) }}" required>
                    @error('username')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label">Email <span class="text-danger">*</span></label>
                    <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email', $item->email) }}" required>
                    @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label">No HP</label>
                    <input type="text" name="no_hp" class="form-control" value="{{ old('no_hp', $item->no_hp) }}">
                </div>
                <div class="col-md-6">
                    <label class="form-label">Role <span class="text-danger">*</span></label>
                    <select name="role" class="form-select" @disabled($item->id === auth()->id())>
                        <option value="kasir" @selected(old('role', $item->role) == 'kasir')>Kasir</option>
                        <option value="admin" @selected(old('role', $item->role) == 'admin')>Admin</option>
                    </select>
                    @if ($item->id === auth()->id())<input type="hidden" name="role" value="admin">@endif
                </div>
                <div class="col-md-6 d-flex align-items-end">
                    <div class="form-check form-switch">
                        <input type="checkbox" class="form-check-input" name="is_active" value="1" id="aktif" @checked(old('is_active', $item->is_active))>
                        <label class="form-check-label" for="aktif">Akun Aktif</label>
                    </div>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Password {!! $item->exists ? '<small class="text-muted">(kosongkan jika tidak diubah)</small>' : '<span class="text-danger">*</span>' !!}</label>
                    <input type="password" name="password" class="form-control @error('password') is-invalid @enderror" {{ $item->exists ? '' : 'required' }}>
                    @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label">Konfirmasi Password</label>
                    <input type="password" name="password_confirmation" class="form-control">
                </div>
            </div>
            <div class="mt-4">
                <button class="btn btn-kopi"><i class="bi bi-save"></i> Simpan</button>
                <a href="{{ route('kasir.index') }}" class="btn btn-light">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
