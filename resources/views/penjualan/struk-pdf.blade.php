<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <style>
        @page { margin: 10px; }
        body { font-family: DejaVu Sans Mono, monospace; font-size: 9px; color: #000; }
        .c { text-align: center; } .r { text-align: right; }
        .line { border-top: 1px dashed #000; margin: 5px 0; }
        table { width: 100%; border-collapse: collapse; }
        td { padding: 1px 0; vertical-align: top; }
        h3 { margin: 0; font-size: 13px; }
    </style>
</head>
<body>
    <div class="c">
        <h3>KOPI NUSANTARA</h3>
        <div>Jl. Kopi No. 1, Tangerang Selatan</div>
        <div>Telp. 0812-0000-0000</div>
    </div>
    <div class="line"></div>
    <table>
        <tr><td>No</td><td>: {{ $penjualan->no_transaksi }}</td></tr>
        <tr><td>Tanggal</td><td>: {{ $penjualan->created_at->format('d/m/Y H:i:s') }}</td></tr>
        <tr><td>Kasir</td><td>: {{ $penjualan->kasir->name }}</td></tr>
        <tr><td>Pelanggan</td><td>: {{ $penjualan->nama_pelanggan ?: 'Umum' }}</td></tr>
    </table>
    <div class="line"></div>
    <table>
        @foreach ($penjualan->detail as $d)
            <tr><td colspan="2">{{ $d->kopi->nama }}</td></tr>
            <tr>
                <td>{{ $d->qty }} x {{ number_format($d->harga, 0, ',', '.') }}</td>
                <td class="r">{{ number_format($d->subtotal, 0, ',', '.') }}</td>
            </tr>
        @endforeach
    </table>
    <div class="line"></div>
    <table>
        <tr><td><b>GRAND TOTAL</b></td><td class="r"><b>{{ number_format($penjualan->grand_total, 0, ',', '.') }}</b></td></tr>
        <tr><td>Bayar</td><td class="r">{{ number_format($penjualan->bayar, 0, ',', '.') }}</td></tr>
        <tr><td>Kembali</td><td class="r">{{ number_format($penjualan->kembali, 0, ',', '.') }}</td></tr>
    </table>
    <div class="line"></div>
    <div class="c">Terima kasih & selamat ngopi!</div>
</body>
</html>
