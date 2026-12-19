@extends('layouts.app')
@section('title', 'Jenis Kopi')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="page-title mb-0"><i class="bi bi-tags me-1"></i> Data Jenis Kopi</h4>
    <a href="{{ route('jenis-kopi.create') }}" class="btn btn-kopi"><i class="bi bi-plus-lg"></i> Tambah</a>
</div>

<div class="card">
    <div class="card-body">
        <form class="row g-2 mb-3">
            <div class="col-md-4"><input type="text" name="q" value="{{ request('q') }}" class="form-control" placeholder="Cari kode / nama..."></div>
            <div class="col-auto"><button class="btn btn-outline-kopi"><i class="bi bi-search"></i> Cari</button></div>
        </form>
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead><tr><th width="50">No</th><th>Kode</th><th>Nama Jenis</th><th>Deskripsi</th><th class="text-center">Jml Produk</th><th width="110">Aksi</th></tr></thead>
                <tbody>
                @forelse ($data as $i => $row)
                    <tr>
                        <td>{{ $data->firstItem() + $i }}</td>
                        <td><span class="badge bg-kopi">{{ $row->kode }}</span></td>
                        <td class="fw-semibold">{{ $row->nama }}</td>
                        <td class="small text-muted">{{ $row->deskripsi }}</td>
                        <td class="text-center">{{ $row->kopi_count }}</td>
                        <td>
                            <a href="{{ route('jenis-kopi.edit', $row) }}" class="btn btn-sm btn-outline-kopi" title="Edit"><i class="bi bi-pencil"></i></a>
                            @include('partials.delete', ['action' => route('jenis-kopi.destroy', $row)])
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-center text-muted">Data kosong.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
        {{ $data->links() }}
    </div>
</div>
@endsection
