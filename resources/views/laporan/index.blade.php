@extends('layouts.app')
@section('title', 'Laporan Penjualan')

@section('content')
<h4 class="page-title mb-3"><i class="bi bi-file-earmark-bar-graph me-1"></i> Laporan Transaksi Penjualan Kopi</h4>

<div class="card mb-3">
    <div class="card-body">
        <form class="row g-2 align-items-end" id="formFilter">
            <div class="col-md-3">
                <label class="form-label small mb-0">Dari Tanggal</label>
                <input type="date" name="dari" class="form-control" value="{{ $filter['dari'] }}">
            </div>
            <div class="col-md-3">
                <label class="form-label small mb-0">Sampai Tanggal</label>
                <input type="date" name="sampai" class="form-control" value="{{ $filter['sampai'] }}">
            </div>
            <div class="col-md-3">
                <label class="form-label small mb-0">Kasir</label>
                <select name="kasir" class="form-select">
                    <option value="">Semua Kasir</option>
                    @foreach ($kasir as $k)
                        <option value="{{ $k->id }}" @selected($filter['kasir'] == $k->id)>{{ $k->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <div class="form-check mb-2">
                    <input type="checkbox" class="form-check-input" name="detail" value="1" id="detail" @checked($filter['detail'])>
                    <label for="detail" class="form-check-label small">Tampilkan detail item</label>
                </div>
            </div>
            <div class="col-12 d-flex gap-2 flex-wrap">
                <button class="btn btn-kopi"><i class="bi bi-funnel"></i> Tampilkan</button>
                <a href="{{ route('laporan.excel', request()->query()) }}" class="btn btn-success"><i class="bi bi-file-earmark-excel"></i> Export Excel</a>
                <a href="{{ route('laporan.pdf', request()->query()) }}" class="btn btn-danger"><i class="bi bi-file-earmark-pdf"></i> Export PDF</a>
            </div>
        </form>
    </div>
</div>

<div class="row g-3 mb-3">
    <div class="col-md-4"><div class="card"><div class="card-body"><div class="text-muted small">Jumlah Transaksi</div><div class="fs-4 fw-bold">{{ $data->count() }}</div></div></div></div>
    <div class="col-md-4"><div class="card"><div class="card-body"><div class="text-muted small">Total Item Terjual</div><div class="fs-4 fw-bold">{{ $data->sum('total_item') }}</div></div></div></div>
    <div class="col-md-4"><div class="card"><div class="card-body"><div class="text-muted small">Total Penjualan</div><div class="fs-4 fw-bold text-kopi">Rp {{ number_format($data->sum('grand_total'), 0, ',', '.') }}</div></div></div></div>
</div>

<div class="card">
    <div class="card-header">Periode {{ \Carbon\Carbon::parse($filter['dari'])->format('d/m/Y') }} s/d {{ \Carbon\Carbon::parse($filter['sampai'])->format('d/m/Y') }} — {{ $filter['nama_kasir'] }}</div>
    <div class="table-responsive">
        <table class="table table-hover mb-0 align-middle">
            <thead><tr><th>No</th><th>No Transaksi</th><th>Tanggal Create</th><th>Kasir</th><th>Pelanggan</th><th class="text-center">Item</th><th class="text-end">Grand Total</th></tr></thead>
            <tbody>
            @forelse ($data as $i => $p)
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td><a href="{{ route('penjualan.show', $p) }}" class="text-kopi fw-semibold">{{ $p->no_transaksi }}</a></td>
                    <td>{{ $p->created_at->format('d/m/Y H:i') }}</td>
                    <td>{{ $p->kasir->name }}</td>
                    <td>{{ $p->nama_pelanggan ?: '-' }}</td>
                    <td class="text-center">{{ $p->total_item }}</td>
                    <td class="text-end fw-semibold">Rp {{ number_format($p->grand_total, 0, ',', '.') }}</td>
                </tr>
                @if ($filter['detail'])
                    @foreach ($p->detail as $d)
                        <tr class="small text-muted">
                            <td></td><td colspan="3" class="ps-4">↳ {{ $d->kopi->nama }} ({{ $d->kopi->jenisKopi->nama }})</td>
                            <td>{{ $d->qty }} x Rp {{ number_format($d->harga, 0, ',', '.') }}</td><td></td>
                            <td class="text-end">Rp {{ number_format($d->subtotal, 0, ',', '.') }}</td>
                        </tr>
                    @endforeach
                @endif
            @empty
                <tr><td colspan="7" class="text-center text-muted">Tidak ada transaksi pada periode ini.</td></tr>
            @endforelse
            </tbody>
            <tfoot>
                <tr class="table-light"><th colspan="5" class="text-end">TOTAL</th><th class="text-center">{{ $data->sum('total_item') }}</th>
                    <th class="text-end">Rp {{ number_format($data->sum('grand_total'), 0, ',', '.') }}</th></tr>
            </tfoot>
        </table>
    </div>
</div>
@endsection
