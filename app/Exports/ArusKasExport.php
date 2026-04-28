<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;

class ArusKasExport implements FromArray, WithStyles, ShouldAutoSize
{
    protected $data;

    public function __construct($data)
    {
        $this->data = $data;
    }

    public function array(): array
    {
        $rows = [
            ['LAPORAN ARUS KAS'],
            ['PT. Mapan Tekno Sejahtera'],
            ['Metode: Langsung'],
            ['Periode ' . ($this->data['periode']->nama_periode ?? '-')],
            [''],
            ['ARUS KAS DARI AKTIVITAS OPERASI', ''],
            ['Kas Masuk:', ''],
            ['    Penerimaan dari pelanggan', $this->data['kasMasuk']['pelanggan']],
            ['    Penerimaan lainnya', $this->data['kasMasuk']['lainnya']],
            ['TOTAL KAS MASUK', $this->data['kasMasuk']['total']],
            [''],
            ['Kas Keluar:', ''],
            ['    Pembayaran beban', -$this->data['kasKeluar']['beban']],
            ['    Pembayaran lainnya', -$this->data['kasKeluar']['lainnya']],
            ['TOTAL KAS KELUAR', -$this->data['kasKeluar']['total']],
            [''],
            ['KAS BERSIH', $this->data['kasBersih']],
            [''],
            ['SALDO AWAL KAS', $this->data['saldoAwalKas']],
            ['SALDO AKHIR KAS', $this->data['saldoAkhirKas']],
        ];

        return $rows;
    }

    public function styles(Worksheet $sheet)
    {
        $lastRow = $sheet->getHighestRow();

        // Header Laporan (Center & Bold)
        $sheet->mergeCells('A1:B1');
        $sheet->mergeCells('A2:B2');
        $sheet->mergeCells('A3:B3');
        $sheet->mergeCells('A4:B4');
        $sheet->getStyle('A1:B4')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle('A1:A2')->getFont()->setBold(true)->setSize(12);

        // Styling Baris Berdasarkan Konten
        foreach ($sheet->getRowIterator() as $row) {
            $rowIndex = $row->getRowIndex();
            $cellValue = trim($sheet->getCell('A' . $rowIndex)->getValue());

            // Header Utama Aktivitas
            if ($cellValue === 'ARUS KAS DARI AKTIVITAS OPERASI') {
                $sheet->getStyle('A' . $rowIndex . ':B' . $rowIndex)->getFont()->setBold(true);
                $sheet->getStyle('A' . $rowIndex . ':B' . $rowIndex)->getFill()
                    ->setFillType(Fill::FILL_SOLID)->getStartColor()->setARGB('E9ECEF');
            }

            // Sub-header (Kas Masuk / Kas Keluar)
            if (in_array($cellValue, ['Kas Masuk:', 'Kas Keluar:'])) {
                $sheet->getStyle('A' . $rowIndex)->getFont()->setBold(true);
            }

            // Total Section (Bold)
            if (in_array($cellValue, ['TOTAL KAS MASUK', 'TOTAL KAS KELUAR', 'KAS BERSIH'])) {
                $sheet->getStyle('A' . $rowIndex . ':B' . $rowIndex)->getFont()->setBold(true);
                $sheet->getStyle('A' . $rowIndex . ':B' . $rowIndex)->getBorders()->getTop()->setBorderStyle(Border::BORDER_THIN);
            }

            if ($cellValue === 'SALDO AKHIR KAS') {
                $sheet->getStyle('A' . $rowIndex . ':B' . $rowIndex)->applyFromArray([
                    'font' => ['bold' => true, 'color' => ['argb' => 'FFFFFF']],
                    'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['argb' => '0D6EFD']] // Blue background
                ]);
            }
        }

        $sheet->getStyle('B6:B' . $lastRow)->getNumberFormat()
            ->setFormatCode('"Rp "#,##0;[Red]" (Rp "#,##0")"');

        return [];
    }
}
