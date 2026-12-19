<?php

namespace App\Http\Controllers;

use App\Models\JenisKopi;
use App\Models\Kopi;
use App\Models\Penjualan;
use App\Models\PenjualanDetail;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $today = now()->toDateString();

        $stats = [
            'jenis_kopi' => JenisKopi::count(),
            'produk' => Kopi::count(),
            'transaksi_hari_ini' => Penjualan::whereDate('tanggal', $today)->count(),
            'omzet_hari_ini' => Penjualan::whereDate('tanggal', $today)->sum('grand_total'),
            'omzet_bulan_ini' => Penjualan::whereYear('tanggal', now()->year)
                ->whereMonth('tanggal', now()->month)->sum('grand_total'),
        ];

        $stokMenipis = Kopi::with('jenisKopi')
            ->whereColumn('stok', '<=', 'stok_minimum')
            ->orderBy('stok')->get();

        $terlaris = PenjualanDetail::select('kopi_id', DB::raw('SUM(qty) as total_qty'), DB::raw('SUM(subtotal) as total_nilai'))
            ->with('kopi')
            ->groupBy('kopi_id')
            ->orderByDesc('total_qty')
            ->limit(5)->get();

        $transaksiTerbaru = Penjualan::with('kasir')->latest('tanggal')->limit(5)->get();

        // Grafik omzet 7 hari terakhir
        $grafik = collect(range(6, 0))->map(function ($i) {
            $tgl = now()->subDays($i);
            return [
                'label' => $tgl->format('d/m'),
                'total' => (float) Penjualan::whereDate('tanggal', $tgl->toDateString())->sum('grand_total'),
            ];
        });

        return view('dashboard', compact('stats', 'stokMenipis', 'terlaris', 'transaksiTerbaru', 'grafik'));
    }
}
