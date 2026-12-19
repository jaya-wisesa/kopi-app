<?php

namespace App\Exports;

use Carbon\Carbon;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

/**
 * Export laporan penjualan ke Excel (.xlsx) menggunakan PhpSpreadsheet.
 */
class LaporanPenjualanExport
{
    public function __construct(protected $data, protected array $filter)
    {
    }

    public function build(): Spreadsheet
    {
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Laporan Penjualan');

        // Judul
        $sheet->setCellValue('A1', 'LAPORAN TRANSAKSI PENJUALAN KOPI - KOPI NUSANTARA');
        $sheet->mergeCells('A1:G1');
        $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(14);

        $periode = 'Periode: ' . Carbon::parse($this->filter['dari'])->format('d/m/Y')
            . ' s/d ' . Carbon::parse($this->filter['sampai'])->format('d/m/Y')
            . ' | Kasir: ' . $this->filter['nama_kasir'];
        $sheet->setCellValue('A2', $periode);
        $sheet->mergeCells('A2:G2');

        // Header tabel
        $headers = ['No', 'No Transaksi', 'Tanggal Create', 'Kasir', 'Pelanggan', 'Total Item', 'Grand Total'];
        $sheet->fromArray($headers, null, 'A4');
        $sheet->getStyle('A4:G4')->applyFromArray([
            'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => '4B2E2A']],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
        ]);

        $row = 5;
        foreach ($this->data as $i => $p) {
            $sheet->fromArray([
                $i + 1,
                $p->no_transaksi,
                $p->created_at->format('d/m/Y H:i:s'),
                $p->kasir->name,
                $p->nama_pelanggan ?: '-',
                (int) $p->total_item,
                (float) $p->grand_total,
            ], null, 'A' . $row);
            $row++;

            if ($this->filter['detail']) {
                foreach ($p->detail as $d) {
                    $sheet->setCellValue('B' . $row, '   - ' . $d->kopi->nama . ' (' . $d->kopi->jenisKopi->nama . ')');
                    $sheet->setCellValue('E' . $row, $d->qty . ' x ' . number_format($d->harga, 0, ',', '.'));
                    $sheet->setCellValue('G' . $row, (float) $d->subtotal);
                    $sheet->getStyle('A' . $row . ':G' . $row)->getFont()->setItalic(true)->getColor()->setRGB('777777');
                    $row++;
                }
            }
        }

        // Total
        $sheet->setCellValue('A' . $row, 'TOTAL (' . count($this->data) . ' transaksi)');
        $sheet->mergeCells('A' . $row . ':E' . $row);
        $sheet->setCellValue('F' . $row, (int) $this->data->sum('total_item'));
        $sheet->setCellValue('G' . $row, (float) $this->data->sum('grand_total'));
        $sheet->getStyle('A' . $row . ':G' . $row)->applyFromArray([
            'font' => ['bold' => true],
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => 'F5EBE0']],
        ]);
        $sheet->getStyle('A' . $row)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT);

        // Format angka rupiah, border, lebar kolom
        $sheet->getStyle('G5:G' . $row)->getNumberFormat()->setFormatCode('"Rp "#,##0');
        $sheet->getStyle('A4:G' . $row)->getBorders()->getAllBorders()->setBorderStyle(Border::BORDER_THIN);
        foreach (range('A', 'G') as $col) {
            $sheet->getColumnDimension($col)->setAutoSize(true);
        }

        return $spreadsheet;
    }

    public function download(string $filename)
    {
        $spreadsheet = $this->build();

        return response()->streamDownload(function () use ($spreadsheet) {
            (new Xlsx($spreadsheet))->save('php://output');
        }, $filename, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ]);
    }
}
