@extends('layouts.app')
@section('title', $item->exists ? 'Edit Jenis Kopi' : 'Tambah Jenis Kopi')

@section('content')
<h4 class="page-title mb-3">{{ $item->exists ? 'Edit' : 'Tambah' }} Jenis Kopi</h4>
<div class="card" style="max-width: 700px">
    <div class="card-body">
        <form method="POST" action="{{ $item->exists ? route('jenis-kopi.update', $item) : route('jenis-kopi.store') }}">
            @csrf
            @if ($item->exists) @method('PUT') @endif
            <div class="row g-3">
                <div class="col-md-4">
                    <label class="form-label">Kode <span class="text-danger">*</span></label>
                    <input type="text" name="kode" class="form-control text-uppercase @error('kode') is-invalid @enderror" value="{{ old('kode', $item->kode) }}" maxlength="10" required>
                    @error('kode')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-8">
                    <label class="form-label">Nama Jenis <span class="text-danger">*</span></label>
                    <input type="text" name="nama" class="form-control @error('nama') is-invalid @enderror" value="{{ old('nama', $item->nama) }}" required>
                    @error('nama')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-12">
                    <label class="form-label">Deskripsi</label>
                    <textarea name="deskripsi" rows="3" class="form-control">{{ old('deskripsi', $item->deskripsi) }}</textarea>
                </div>
            </div>
            <div class="mt-4">
                <button class="btn btn-kopi"><i class="bi bi-save"></i> Simpan</button>
                <a href="{{ route('jenis-kopi.index') }}" class="btn btn-light">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
