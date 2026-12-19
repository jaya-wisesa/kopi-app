@extends('layouts.app')
@section('title', 'Data Penjualan')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="page-title mb-0"><i class="bi bi-receipt me-1"></i> Data Transaksi Penjualan</h4>
    <a href="{{ route('penjualan.create') }}" class="btn btn-kopi"><i class="bi bi-cart-plus"></i> Penjualan Baru</a>
</div>

<div class="card">
    <div class="card-body">
        <form class="row g-2 mb-3">
            <div class="col-md-4"><input type="text" name="q" value="{{ request('q') }}" class="form-control" placeholder="Cari no transaksi / pelanggan..."></div>
            <div class="col-md-3"><input type="date" name="tanggal" value="{{ request('tanggal') }}" class="form-control"></div>
            <div class="col-auto"><button class="btn btn-outline-kopi"><i class="bi bi-search"></i> Filter</button>
                <a href="{{ route('penjualan.index') }}" class="btn btn-light">Reset</a></div>
        </form>
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead><tr><th>No</th><th>No Transaksi</th><th>Tanggal Create</th><th>Kasir</th><th>Pelanggan</th><th class="text-center">Item</th><th class="text-end">Grand Total</th><th width="140">Aksi</th></tr></thead>
                <tbody>
                @forelse ($data as $i => $row)
                    <tr>
                        <td>{{ $data->firstItem() + $i }}</td>
                        <td class="fw-semibold text-kopi">{{ $row->no_transaksi }}</td>
                        <td class="small">{{ $row->created_at->format('d/m/Y H:i:s') }}</td>
                        <td>{{ $row->kasir->name }}</td>
                        <td>{{ $row->nama_pelanggan ?: '-' }}</td>
                        <td class="text-center">{{ $row->total_item }}</td>
                        <td class="text-end fw-semibold">Rp {{ number_format($row->grand_total, 0, ',', '.') }}</td>
                        <td>
                            <a href="{{ route('penjualan.show', $row) }}" class="btn btn-sm btn-outline-kopi" title="Detail"><i class="bi bi-eye"></i></a>
                            <a href="{{ route('penjualan.struk', $row) }}" target="_blank" class="btn btn-sm btn-outline-secondary" title="Cetak Struk PDF"><i class="bi bi-printer"></i></a>
                            @if (auth()->user()->isAdmin())
                                @include('partials.delete', ['action' => route('penjualan.destroy', $row), 'confirm' => 'Batalkan transaksi ini? Stok akan dikembalikan.'])
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="8" class="text-center text-muted">Belum ada transaksi.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
        {{ $data->links() }}
    </div>
</div>
@endsection
