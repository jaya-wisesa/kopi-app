<?php

namespace App\Http\Controllers;

use App\Exports\LaporanPenjualanExport;
use App\Models\Penjualan;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        [$data, $filter] = $this->getData($request);
        $kasir = User::orderBy('name')->get();

        return view('laporan.index', compact('data', 'filter', 'kasir'));
    }

    public function excel(Request $request)
    {
        [$data, $filter] = $this->getData($request);
        $file = 'laporan-penjualan-kopi-' . $filter['dari'] . '-sd-' . $filter['sampai'] . '.xlsx';

        return (new LaporanPenjualanExport($data, $filter))->download($file);
    }

    public function pdf(Request $request)
    {
        [$data, $filter] = $this->getData($request);

        $pdf = Pdf::loadView('laporan.pdf', compact('data', 'filter'))->setPaper('a4', 'landscape');

        return $pdf->download('laporan-penjualan-kopi-' . $filter['dari'] . '-sd-' . $filter['sampai'] . '.pdf');
    }

    private function getData(Request $request): array
    {
        $filter = [
            'dari' => $request->input('dari', now()->startOfMonth()->toDateString()),
            'sampai' => $request->input('sampai', now()->toDateString()),
            'kasir' => $request->input('kasir'),
            'detail' => $request->boolean('detail', false),
        ];

        $data = Penjualan::with(['kasir', 'detail.kopi.jenisKopi'])
            ->whereDate('tanggal', '>=', $filter['dari'])
            ->whereDate('tanggal', '<=', $filter['sampai'])
            ->when($filter['kasir'], fn ($q, $k) => $q->where('user_id', $k))
            ->orderBy('tanggal')->get();

        $filter['nama_kasir'] = $filter['kasir'] ? optional(User::find($filter['kasir']))->name : 'Semua Kasir';

        return [$data, $filter];
    }
}
