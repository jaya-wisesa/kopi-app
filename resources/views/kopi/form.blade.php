@extends('layouts.app')
@section('title', $item->exists ? 'Edit Kopi' : 'Tambah Kopi')

@section('content')
<h4 class="page-title mb-3">{{ $item->exists ? 'Edit' : 'Tambah' }} Data Kopi</h4>
<div class="card" style="max-width: 850px">
    <div class="card-body">
        <form method="POST" action="{{ $item->exists ? route('kopi.update', $item) : route('kopi.store') }}">
            @csrf
            @if ($item->exists) @method('PUT') @endif
            <div class="row g-3">
                <div class="col-md-4">
                    <label class="form-label">Kode Kopi <span class="text-danger">*</span></label>
                    <input type="text" name="kode" class="form-control @error('kode') is-invalid @enderror" value="{{ old('kode', $item->kode) }}" placeholder="KP-014" required>
                    @error('kode')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-8">
                    <label class="form-label">Nama Kopi <span class="text-danger">*</span></label>
                    <input type="text" name="nama" class="form-control @error('nama') is-invalid @enderror" value="{{ old('nama', $item->nama) }}" required>
                    @error('nama')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label">Jenis Kopi <span class="text-danger">*</span></label>
                    <select name="jenis_kopi_id" class="form-select @error('jenis_kopi_id') is-invalid @enderror" required>
                        <option value="">-- Pilih Jenis --</option>
                        @foreach ($jenis as $j)
                            <option value="{{ $j->id }}" @selected(old('jenis_kopi_id', $item->jenis_kopi_id) == $j->id)>{{ $j->kode }} - {{ $j->nama }}</option>
                        @endforeach
                    </select>
                    @error('jenis_kopi_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label">Satuan <span class="text-danger">*</span></label>
                    <select name="satuan" class="form-select">
                        @foreach (['cup', 'pack', 'botol', 'kg', 'gram'] as $s)
                            <option @selected(old('satuan', $item->satuan) == $s)>{{ $s }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Harga Jual (Price List) <span class="text-danger">*</span></label>
                    <div class="input-group"><span class="input-group-text">Rp</span>
                        <input type="number" name="harga" min="0" class="form-control @error('harga') is-invalid @enderror" value="{{ old('harga', $item->harga ? (int) $item->harga : '') }}" required></div>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Stok Awal</label>
                    @if ($item->exists)
                        <input type="number" class="form-control" value="{{ $item->stok }}" disabled>
                        <div class="form-text">Ubah stok lewat menu <a href="{{ route('stok.index') }}">Stok Kopi</a>.</div>
                    @else
                        <input type="number" name="stok" min="0" class="form-control" value="{{ old('stok', 0) }}">
                    @endif
                </div>
                <div class="col-md-4">
                    <label class="form-label">Stok Minimum <span class="text-danger">*</span></label>
                    <input type="number" name="stok_minimum" min="0" class="form-control" value="{{ old('stok_minimum', $item->stok_minimum) }}" required>
                </div>
                <div class="col-12">
                    <label class="form-label">Keterangan</label>
                    <textarea name="keterangan" rows="2" class="form-control">{{ old('keterangan', $item->keterangan) }}</textarea>
                </div>
            </div>
            <div class="mt-4">
                <button class="btn btn-kopi"><i class="bi bi-save"></i> Simpan</button>
                <a href="{{ route('kopi.index') }}" class="btn btn-light">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
