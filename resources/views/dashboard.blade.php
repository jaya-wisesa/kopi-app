@extends('layouts.app')
@section('title', 'Dashboard')

@section('content')
<h4 class="page-title mb-1">Dashboard</h4>
<p class="text-muted mb-4">Halo, {{ auth()->user()->name }}! Ini ringkasan penjualan kopi hari ini ☕</p>

<div class="row g-3 mb-4">
    @php
        $cards = [
            ['Omzet Hari Ini', 'Rp ' . number_format($stats['omzet_hari_ini'], 0, ',', '.'), 'bi-cash-coin', '#6f4e37'],
            ['Transaksi Hari Ini', $stats['transaksi_hari_ini'], 'bi-receipt', '#c69c6d'],
            ['Omzet Bulan Ini', 'Rp ' . number_format($stats['omzet_bulan_ini'], 0, ',', '.'), 'bi-graph-up-arrow', '#4b2e2a'],
            ['Produk Kopi', $stats['produk'] . ' item / ' . $stats['jenis_kopi'] . ' jenis', 'bi-cup-hot', '#8d6e63'],
        ];
    @endphp
    @foreach ($cards as $c)
        <div class="col-sm-6 col-xl-3">
            <div class="card stat-card h-100">
                <div class="card-body d-flex align-items-center gap-3">
                    <div class="icon" style="background: {{ $c[3] }}"><i class="bi {{ $c[2] }}"></i></div>
                    <div>
                        <div class="text-muted small">{{ $c[0] }}</div>
                        <div class="value">{{ $c[1] }}</div>
                    </div>
                </div>
            </div>
        </div>
    @endforeach
</div>

<div class="row g-3">
    <div class="col-lg-8">
        <div class="card h-100">
            <div class="card-header"><i class="bi bi-bar-chart me-1"></i> Omzet 7 Hari Terakhir</div>
            <div class="card-body"><canvas id="chartOmzet" height="120"></canvas></div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="card h-100">
            <div class="card-header"><i class="bi bi-trophy me-1"></i> Kopi Terlaris</div>
            <ul class="list-group list-group-flush">
                @forelse ($terlaris as $i => $t)
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        <span><span class="badge bg-kopi me-2">{{ $i + 1 }}</span>{{ $t->kopi->nama ?? '-' }}</span>
                        <span class="fw-semibold">{{ $t->total_qty }} terjual</span>
                    </li>
                @empty
                    <li class="list-group-item text-muted">Belum ada penjualan.</li>
                @endforelse
            </ul>
        </div>
    </div>

    <div class="col-lg-7">
        <div class="card">
            <div class="card-header d-flex justify-content-between">
                <span><i class="bi bi-clock-history me-1"></i> Transaksi Terbaru</span>
                <a href="{{ route('penjualan.index') }}" class="small text-kopi">Lihat semua</a>
            </div>
            <div class="table-responsive">
                <table class="table table-hover mb-0 align-middle">
                    <thead><tr><th>No Transaksi</th><th>Tanggal</th><th>Kasir</th><th class="text-end">Grand Total</th></tr></thead>
                    <tbody>
                    @forelse ($transaksiTerbaru as $p)
                        <tr>
                            <td><a href="{{ route('penjualan.show', $p) }}" class="text-kopi fw-semibold">{{ $p->no_transaksi }}</a></td>
                            <td class="small">{{ $p->tanggal->format('d/m/Y H:i') }}</td>
                            <td>{{ $p->kasir->name }}</td>
                            <td class="text-end">Rp {{ number_format($p->grand_total, 0, ',', '.') }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="text-center text-muted">Belum ada transaksi.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="col-lg-5">
        <div class="card">
            <div class="card-header text-danger"><i class="bi bi-exclamation-triangle me-1"></i> Stok Menipis</div>
            <ul class="list-group list-group-flush">
                @forelse ($stokMenipis as $k)
                    <li class="list-group-item d-flex justify-content-between">
                        <span>{{ $k->nama }} <small class="text-muted">({{ $k->jenisKopi->nama }})</small></span>
                        <span class="badge bg-danger">{{ $k->stok }} {{ $k->satuan }}</span>
                    </li>
                @empty
                    <li class="list-group-item text-success"><i class="bi bi-check-circle me-1"></i> Semua stok aman.</li>
                @endforelse
            </ul>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script>
    const g = @json($grafik);
    new Chart(document.getElementById('chartOmzet'), {
        type: 'bar',
        data: {
            labels: g.map(x => x.label),
            datasets: [{ label: 'Omzet', data: g.map(x => x.total), backgroundColor: '#c69c6d', borderRadius: 8 }]
        },
        options: {
            plugins: { legend: { display: false }, tooltip: { callbacks: { label: c => rupiah(c.raw) } } },
            scales: { y: { ticks: { callback: v => rupiah(v) } } }
        }
    });
</script>
@endpush
