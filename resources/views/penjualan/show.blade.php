@extends('layouts.app')
@section('title', 'Detail Penjualan')

@section('content')
@if (session('saved'))
    <div class="card mb-3 saved-banner border-start border-success border-4">
        <div class="card-body d-flex align-items-center gap-3">
            <i class="bi bi-check-circle-fill text-success" style="font-size:2.5rem"></i>
            <div>
                <h5 class="mb-0">Transaksi Berhasil Disimpan!</h5>
                <small class="text-muted">Data penjualan sudah tercatat dan stok kopi otomatis berkurang.</small>
            </div>
        </div>
    </div>
@endif

<div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
    <h4 class="page-title mb-0"><i class="bi bi-receipt me-1"></i> Detail Transaksi</h4>
    <div>
        <a href="{{ route('penjualan.struk', $penjualan) }}" target="_blank" class="btn btn-outline-kopi"><i class="bi bi-printer"></i> Cetak Struk (PDF)</a>
        <a href="{{ route('penjualan.create') }}" class="btn btn-kopi"><i class="bi bi-cart-plus"></i> Transaksi Baru</a>
    </div>
</div>

<div class="row g-3">
    <div class="col-lg-4">
        <div class="card h-100">
            <div class="card-body">
                <table class="table table-borderless table-sm mb-0">
                    <tr><td class="text-muted">No Transaksi</td><td class="fw-bold text-kopi">{{ $penjualan->no_transaksi }}</td></tr>
                    <tr><td class="text-muted">Tanggal Create</td><td>{{ $penjualan->created_at->translatedFormat('d F Y, H:i:s') }}</td></tr>
                    <tr><td class="text-muted">Kasir Input</td><td><i class="bi bi-person-badge me-1"></i>{{ $penjualan->kasir->name }}</td></tr>
                    <tr><td class="text-muted">Pelanggan</td><td>{{ $penjualan->nama_pelanggan ?: 'Umum' }}</td></tr>
                    <tr><td class="text-muted">Catatan</td><td>{{ $penjualan->catatan ?: '-' }}</td></tr>
                </table>
                <div class="grand-total-box mt-3">
                    <div class="small opacity-75">GRAND TOTAL</div>
                    <div class="value">Rp {{ number_format($penjualan->grand_total, 0, ',', '.') }}</div>
                    <div class="d-flex justify-content-between small mt-2"><span>Bayar</span><span>Rp {{ number_format($penjualan->bayar, 0, ',', '.') }}</span></div>
                    <div class="d-flex justify-content-between small"><span>Kembali</span><span>Rp {{ number_format($penjualan->kembali, 0, ',', '.') }}</span></div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-lg-8">
        <div class="card h-100">
            <div class="card-header">Item Kopi</div>
            <div class="table-responsive">
                <table class="table mb-0 align-middle">
                    <thead><tr><th>No</th><th>Kode</th><th>Nama Kopi</th><th>Jenis</th><th class="text-end">Harga</th><th class="text-center">Qty</th><th class="text-end">Subtotal</th></tr></thead>
                    <tbody>
                    @foreach ($penjualan->detail as $i => $d)
                        <tr>
                            <td>{{ $i + 1 }}</td>
                            <td>{{ $d->kopi->kode }}</td>
                            <td>{{ $d->kopi->nama }}</td>
                            <td class="small">{{ $d->kopi->jenisKopi->nama }}</td>
                            <td class="text-end">Rp {{ number_format($d->harga, 0, ',', '.') }}</td>
                            <td class="text-center">{{ $d->qty }}</td>
                            <td class="text-end fw-semibold">Rp {{ number_format($d->subtotal, 0, ',', '.') }}</td>
                        </tr>
                    @endforeach
                    </tbody>
                    <tfoot>
                        <tr class="table-light"><th colspan="5" class="text-end">Grand Total</th><th class="text-center">{{ $penjualan->total_item }}</th>
                            <th class="text-end">Rp {{ number_format($penjualan->grand_total, 0, ',', '.') }}</th></tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
