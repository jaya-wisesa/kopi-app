@extends('layouts.app')
@section('title', 'Data Kasir')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="page-title mb-0"><i class="bi bi-people me-1"></i> Data Kasir / Pengguna</h4>
    <a href="{{ route('kasir.create') }}" class="btn btn-kopi"><i class="bi bi-plus-lg"></i> Tambah</a>
</div>

<div class="card">
    <div class="card-body">
        <form class="row g-2 mb-3">
            <div class="col-md-4"><input type="text" name="q" value="{{ request('q') }}" class="form-control" placeholder="Cari nama / username..."></div>
            <div class="col-auto"><button class="btn btn-outline-kopi"><i class="bi bi-search"></i> Cari</button></div>
        </form>
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead><tr><th>No</th><th>Nama</th><th>Username</th><th>Email</th><th>No HP</th><th>Role</th><th>Status</th><th class="text-center">Transaksi</th><th width="110">Aksi</th></tr></thead>
                <tbody>
                @forelse ($data as $i => $row)
                    <tr>
                        <td>{{ $data->firstItem() + $i }}</td>
                        <td class="fw-semibold">{{ $row->name }}</td>
                        <td>{{ $row->username }}</td>
                        <td class="small">{{ $row->email }}</td>
                        <td class="small">{{ $row->no_hp }}</td>
                        <td><span class="badge bg-{{ $row->role == 'admin' ? 'dark' : 'secondary' }} text-uppercase">{{ $row->role }}</span></td>
                        <td><span class="badge bg-{{ $row->is_active ? 'success' : 'danger' }}">{{ $row->is_active ? 'Aktif' : 'Nonaktif' }}</span></td>
                        <td class="text-center">{{ $row->penjualan_count }}</td>
                        <td>
                            <a href="{{ route('kasir.edit', $row) }}" class="btn btn-sm btn-outline-kopi"><i class="bi bi-pencil"></i></a>
                                                        <a href="{{ route('kasir.create', ['duplikat' => $row->id]) }}" class="btn btn-sm btn-outline-secondary" title="Duplikat"><i class="bi bi-copy"></i></a>
                            @if ($row->id !== auth()->id())
                                @include('partials.delete', ['action' => route('kasir.destroy', $row)])
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="9" class="text-center text-muted">Data kosong.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
        {{ $data->links() }}
    </div>
</div>
@endsection
