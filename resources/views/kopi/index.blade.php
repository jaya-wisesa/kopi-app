@extends('layouts.app')
@section('title', 'Data Kopi')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="page-title mb-0"><i class="bi bi-cup-straw me-1"></i> Data Kopi &amp; Price List</h4>
    <a href="{{ route('kopi.create') }}" class="btn btn-kopi"><i class="bi bi-plus-lg"></i> Tambah</a>
</div>

<div class="card">
    <div class="card-body">
        <form class="row g-2 mb-3">
            <div class="col-md-4"><input type="text" name="q" value="{{ request('q') }}" class="form-control" placeholder="Cari kode / nama kopi..."></div>
            <div class="col-md-3">
                <select name="jenis" class="form-select">
                    <option value="">Semua Jenis</option>
                    @foreach ($jenis as $j)
                        <option value="{{ $j->id }}" @selected(request('jenis') == $j->id)>{{ $j->nama }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-auto"><button class="btn btn-outline-kopi"><i class="bi bi-search"></i> Filter</button></div>
        </form>
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead><tr><th>No</th><th>Kode</th><th>Nama Kopi</th><th>Jenis</th><th>Satuan</th><th class="text-end">Harga</th><th class="text-center">Stok</th><th width="110">Aksi</th></tr></thead>
                <tbody>
                @forelse ($data as $i => $row)
                    <tr>
                        <td>{{ $data->firstItem() + $i }}</td>
                        <td>{{ $row->kode }}</td>
                        <td class="fw-semibold">{{ $row->nama }}</td>
                        <td><span class="badge bg-light text-dark border">{{ $row->jenisKopi->nama }}</span></td>
                        <td>{{ $row->satuan }}</td>
                        <td class="text-end">Rp {{ number_format($row->harga, 0, ',', '.') }}</td>
                        <td class="text-center"><span class="badge bg-{{ $row->stok_menipis ? 'danger' : 'success' }}">{{ $row->stok }}</span></td>
                        <td>
                            <a href="{{ route('kopi.edit', $row) }}" class="btn btn-sm btn-outline-kopi"><i class="bi bi-pencil"></i></a>
                            @include('partials.delete', ['action' => route('kopi.destroy', $row)])
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="8" class="text-center text-muted">Data kosong.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
        {{ $data->links() }}
    </div>
</div>
@endsection
