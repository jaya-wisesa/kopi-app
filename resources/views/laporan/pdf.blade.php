<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 10px; color: #222; }
        .kop { border-bottom: 3px double #4b2e2a; padding-bottom: 6px; margin-bottom: 10px; }
        .kop h2 { margin: 0; color: #4b2e2a; font-size: 18px; }
        h3 { text-align: center; margin: 5px 0 2px; }
        .sub { text-align: center; margin-bottom: 10px; }
        table { width: 100%; border-collapse: collapse; }
        th { background: #4b2e2a; color: #fff; padding: 6px 4px; font-size: 10px; }
        td { border-bottom: 1px solid #ddd; padding: 5px 4px; }
        .r { text-align: right; } .c { text-align: center; }
        .det td { color: #666; font-size: 9px; background: #faf6f1; }
        tfoot td { font-weight: bold; background: #f5ebe0; border-top: 2px solid #4b2e2a; }
        .ttd { margin-top: 30px; width: 220px; float: right; text-align: center; }
    </style>
</head>
<body>
    <div class="kop">
        <h2>KOPI NUSANTARA</h2>
        <div>Jl. Kopi No. 1, Tangerang Selatan · Telp. 0812-0000-0000</div>
    </div>

    <h3>LAPORAN TRANSAKSI PENJUALAN KOPI</h3>
    <div class="sub">
        Periode: {{ \Carbon\Carbon::parse($filter['dari'])->format('d/m/Y') }} s/d {{ \Carbon\Carbon::parse($filter['sampai'])->format('d/m/Y') }}
        &nbsp;|&nbsp; Kasir: {{ $filter['nama_kasir'] }}
    </div>

    <table>
        <thead>
            <tr><th>No</th><th>No Transaksi</th><th>Tanggal Create</th><th>Kasir</th><th>Pelanggan</th><th>Item</th><th>Grand Total</th></tr>
        </thead>
        <tbody>
        @forelse ($data as $i => $p)
            <tr>
                <td class="c">{{ $i + 1 }}</td>
                <td>{{ $p->no_transaksi }}</td>
                <td>{{ $p->created_at->format('d/m/Y H:i') }}</td>
                <td>{{ $p->kasir->name }}</td>
                <td>{{ $p->nama_pelanggan ?: '-' }}</td>
                <td class="c">{{ $p->total_item }}</td>
                <td class="r">Rp {{ number_format($p->grand_total, 0, ',', '.') }}</td>
            </tr>
            @if ($filter['detail'])
                @foreach ($p->detail as $d)
                    <tr class="det">
                        <td></td>
                        <td colspan="3">&nbsp;&nbsp;- {{ $d->kopi->nama }} ({{ $d->kopi->jenisKopi->nama }})</td>
                        <td>{{ $d->qty }} x Rp {{ number_format($d->harga, 0, ',', '.') }}</td>
                        <td></td>
                        <td class="r">Rp {{ number_format($d->subtotal, 0, ',', '.') }}</td>
                    </tr>
                @endforeach
            @endif
        @empty
            <tr><td colspan="7" class="c">Tidak ada transaksi.</td></tr>
        @endforelse
        </tbody>
        <tfoot>
            <tr>
                <td colspan="5" class="r">TOTAL ({{ $data->count() }} transaksi)</td>
                <td class="c">{{ $data->sum('total_item') }}</td>
                <td class="r">Rp {{ number_format($data->sum('grand_total'), 0, ',', '.') }}</td>
            </tr>
        </tfoot>
    </table>

    <div class="ttd">
        Dicetak: {{ now()->format('d/m/Y H:i') }}<br>
        oleh {{ auth()->user()->name }}<br><br><br><br>
        ( ______________________ )
    </div>
</body>
</html>
