<?php

namespace App\Services;

use App\Models\ShowroomSetting;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use PhpOffice\PhpSpreadsheet\Cell\DataType;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ExcelExportService
{
    /**
     * Export sales transactions to XLSX spreadsheet.
     */
    public function exportExcel(Builder $query): StreamedResponse
    {
        $transactions = $query->with('motor')
            ->orderBy('tanggal_transaksi', 'asc')
            ->get();

        $setting = ShowroomSetting::first();
        $showroomName = $setting?->nama_showroom ?? 'Andara Motor';

        $spreadsheet = new Spreadsheet;
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Rekap Transaksi');

        // Document Title
        $sheet->mergeCells('A1:L1');
        $sheet->setCellValue('A1', 'LAPORAN REKAP PENJUALAN MOTOR BEKAS');
        $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(16);
        $sheet->getStyle('A1')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

        $sheet->mergeCells('A2:L2');
        $sheet->setCellValueExplicit('A2', strtoupper($showroomName), DataType::TYPE_STRING);
        $sheet->getStyle('A2')->getFont()->setBold(true)->setSize(13);
        $sheet->getStyle('A2')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

        $sheet->mergeCells('A3:L3');
        $sheet->setCellValue('A3', 'Dicetak pada: '.Carbon::now()->translatedFormat('d F Y H:i').' WIB');
        $sheet->getStyle('A3')->getFont()->setItalic(true)->setSize(10);
        $sheet->getStyle('A3')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

        // Table Header
        $headers = [
            'A5' => 'No',
            'B5' => 'Kode Transaksi',
            'C5' => 'Tanggal',
            'D5' => 'Unit Motor',
            'E5' => 'Merk / Tipe',
            'F5' => 'Tahun',
            'G5' => 'Nama Pembeli',
            'H5' => 'No. Telepon',
            'I5' => 'Harga Beli (Rp)',
            'J5' => 'Harga Jual (Rp)',
            'K5' => 'Keuntungan (Rp)',
            'L5' => 'Metode Bayar',
        ];

        foreach ($headers as $cell => $text) {
            $sheet->setCellValue($cell, $text);
        }

        $headerStyle = [
            'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER],
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => '1E3A8A']], // Dark Navy
            'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['rgb' => '000000']]],
        ];
        $sheet->getStyle('A5:L5')->applyFromArray($headerStyle);
        $sheet->getRowDimension(5)->setRowHeight(28);

        // Data Rows
        $row = 6;
        $no = 1;
        foreach ($transactions as $t) {
            $sheet->setCellValue('A'.$row, $no++);
            $sheet->setCellValueExplicit('B'.$row, (string) $t->kode_transaksi, DataType::TYPE_STRING);
            $sheet->setCellValueExplicit('C'.$row, Carbon::parse($t->tanggal_transaksi)->format('d/m/Y'), DataType::TYPE_STRING);
            $sheet->setCellValueExplicit('D'.$row, (string) ($t->motor?->nama_motor ?? '-'), DataType::TYPE_STRING);
            $sheet->setCellValueExplicit('E'.$row, ($t->motor?->merk ?? '-').' / '.($t->motor?->tipe_motor ?? '-'), DataType::TYPE_STRING);
            $sheet->setCellValue('F'.$row, $t->motor?->tahun ?? '-');
            $sheet->setCellValueExplicit('G'.$row, (string) $t->nama_pembeli, DataType::TYPE_STRING);
            $sheet->setCellValueExplicit('H'.$row, (string) $t->no_telepon_pembeli, DataType::TYPE_STRING);
            $sheet->setCellValue('I'.$row, $t->harga_beli);
            $sheet->setCellValue('J'.$row, $t->harga_jual);
            $sheet->setCellValue('K'.$row, $t->keuntungan);
            $sheet->setCellValueExplicit('L'.$row, (string) $t->metode_pembayaran, DataType::TYPE_STRING);

            // Number formatting for currency
            $sheet->getStyle('I'.$row.':K'.$row)->getNumberFormat()->setFormatCode('#,##0');

            $sheet->getStyle('A'.$row)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
            $sheet->getStyle('B'.$row)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
            $sheet->getStyle('C'.$row)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
            $sheet->getStyle('F'.$row)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
            $sheet->getStyle('H'.$row)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
            $sheet->getStyle('L'.$row)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

            // Border for data row
            $sheet->getStyle('A'.$row.':L'.$row)->getBorders()->getAllBorders()->setBorderStyle(Border::BORDER_THIN);

            $row++;
        }

        // Total Row
        if ($row > 6) {
            $sheet->mergeCells('A'.$row.':H'.$row);
            $sheet->setCellValue('A'.$row, 'TOTAL KESELURUHAN');
            $sheet->getStyle('A'.$row)->getFont()->setBold(true);
            $sheet->getStyle('A'.$row)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT);

            $sheet->setCellValue('I'.$row, '=SUM(I6:I'.($row - 1).')');
            $sheet->setCellValue('J'.$row, '=SUM(J6:J'.($row - 1).')');
            $sheet->setCellValue('K'.$row, '=SUM(K6:K'.($row - 1).')');

            $sheet->getStyle('I'.$row.':K'.$row)->getNumberFormat()->setFormatCode('#,##0');
            $sheet->getStyle('A'.$row.':L'.$row)->getFont()->setBold(true);
            $sheet->getStyle('A'.$row.':L'.$row)->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setRGB('E2E8F0');
            $sheet->getStyle('A'.$row.':L'.$row)->getBorders()->getAllBorders()->setBorderStyle(Border::BORDER_THIN);
        }

        // Auto size columns
        foreach (range('A', 'L') as $col) {
            $sheet->getColumnDimension($col)->setAutoSize(true);
        }

        $filename = 'laporan_transaksi_'.Carbon::now()->format('Ymd_His').'.xlsx';

        return response()->stream(function () use ($spreadsheet) {
            $writer = new Xlsx($spreadsheet);
            $writer->setPreCalculateFormulas(false);
            $writer->save('php://output');
        }, 200, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            'Content-Disposition' => 'attachment; filename="'.$filename.'"',
            'Cache-Control' => 'max-age=0',
        ]);
    }
}
