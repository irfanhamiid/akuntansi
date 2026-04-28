<?php

namespace App\Exports;

use App\Models\Akun;
use App\Models\PeriodeAkuntansi;
use App\Models\Perusahaan;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Border;

class NeracaBalanceExport implements FromArray, WithStyles, ShouldAutoSize
{
    public function array(): array
    {
        $perusahaanId = Auth::user()->perusahaan_id;
        $perusahaan = Perusahaan::find($perusahaanId);
        $periode = PeriodeAkuntansi::where('perusahaan_id', $perusahaanId)
            ->where('status', 'open')
            ->first();

        if (!$periode) return [];

        $akuns = Akun::where('akuns.perusahaan_id', $perusahaanId)
            ->leftJoin('jurnal_items', 'akuns.id', '=', 'jurnal_items.akun_id')
            ->leftJoin('jurnals', function ($join) use ($periode) {
                $join->on('jurnals.id', '=', 'jurnal_items.jurnal_id')
                    ->where('jurnals.periode_id', '=', $periode->id);
            })
            ->selectRaw('
                akuns.kode,
                akuns.nama_akun,
                akuns.kelompok_id,
                SUM(COALESCE(jurnal_items.debit, 0)) as t_debit,
                SUM(COALESCE(jurnal_items.kredit, 0)) as t_kredit
            ')
            ->groupBy('akuns.id', 'akuns.kode', 'akuns.nama_akun', 'akuns.kelompok_id')
            ->get();

        // Hitung Laba Rugi untuk Ekuitas
        $totalPendapatan = $akuns->where('kelompok_id', 4)->map(fn($a) => $a->t_kredit - $a->t_debit)->sum();
        $totalBeban = $akuns->where('kelompok_id', 5)->map(fn($a) => $a->t_debit - $a->t_kredit)->sum();
        $labaBersih = $totalPendapatan - $totalBeban;

        $aset = $akuns->where('kelompok_id', 1);
        $liabilitas = $akuns->where('kelompok_id', 2);
        $ekuitas = $akuns->where('kelompok_id', 3);

        $totalAset = $aset->map(fn($a) => $a->t_debit - $a->t_kredit)->sum();
        $totalLiabilitas = $liabilitas->map(fn($a) => $a->t_kredit - $a->t_debit)->sum();
        $totalEkuitas = $ekuitas->map(fn($a) => $a->t_kredit - $a->t_debit)->sum() + $labaBersih;

        $data = [
            ['LAPORAN NERACA'],
            [strtoupper($perusahaan->nama_perusahaan ?? '')],
            ['Periode ' . ($periode->nama_periode ?? '-')],
            [''],
            ['KODE & AKUN', 'NILAI'], // Header Tabel
            ['ASET', '']
        ];

        foreach ($aset as $a) {
            $data[] = ['    ' . $a->kode . ' - ' . $a->nama_akun, $a->t_debit - $a->t_kredit];
        }
        $data[] = ['TOTAL ASET', $totalAset];

        $data[] = ['']; // Spacer

        $data[] = ['KEWAJIBAN & EKUITAS', ''];
        $data[] = ['  LIABILITAS', ''];
        foreach ($liabilitas as $l) {
            $data[] = ['    ' . $l->kode . ' - ' . $l->nama_akun, $l->t_kredit - $l->t_debit];
        }

        $data[] = ['  EKUITAS', ''];
        foreach ($ekuitas as $e) {
            $data[] = ['    ' . $e->kode . ' - ' . $e->nama_akun, $e->t_kredit - $e->t_debit];
        }
        $data[] = ['    Laba Tahun Berjalan (Laba Rugi)', $labaBersih];

        $data[] = ['TOTAL LIABILITAS & EKUITAS', $totalLiabilitas + $totalEkuitas];

        return $data;
    }

    public function styles(Worksheet $sheet)
    {
        $lastRow = $sheet->getHighestRow();

        // Header Style
        $sheet->mergeCells('A1:B1');
        $sheet->mergeCells('A2:B2');
        $sheet->mergeCells('A3:B3');
        $sheet->getStyle('A1:A3')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle('A1:A2')->getFont()->setBold(true)->setSize(12);

        // Header Table
        $sheet->getStyle('A5:B5')->getFont()->setBold(true);
        $sheet->getStyle('A5:B5')->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setARGB('F8F9FA');

        foreach ($sheet->getRowIterator() as $row) {
            $cellValue = trim($sheet->getCell('A' . $row->getRowIndex())->getValue());

            // Section Header (ASET, KEWAJIBAN)
            if (in_array($cellValue, ['ASET', 'KEWAJIBAN & EKUITAS'])) {
                $sheet->getStyle('A' . $row->getRowIndex() . ':B' . $row->getRowIndex())->getFont()->setBold(true);
                $sheet->getStyle('A' . $row->getRowIndex() . ':B' . $row->getRowIndex())->getFill()
                    ->setFillType(Fill::FILL_SOLID)->getStartColor()->setARGB('E9ECEF');
            }

            // Sub-Section (LIABILITAS, EKUITAS)
            if (in_array($cellValue, ['LIABILITAS', 'EKUITAS'])) {
                $sheet->getStyle('A' . $row->getRowIndex())->getFont()->setBold(true)->setItalic(true);
            }

            // Row Total Aset
            if ($cellValue === 'TOTAL ASET') {
                $sheet->getStyle('A' . $row->getRowIndex() . ':B' . $row->getRowIndex())->getFont()->setBold(true);
                $sheet->getStyle('A' . $row->getRowIndex() . ':B' . $row->getRowIndex())->getFill()
                    ->setFillType(Fill::FILL_SOLID)->getStartColor()->setARGB('D1ECF1'); // Light Blue
            }

            // Row Total Akhir
            if ($cellValue === 'TOTAL LIABILITAS & EKUITAS') {
                $sheet->getStyle('A' . $row->getRowIndex() . ':B' . $row->getRowIndex())->getFont()->setBold(true);
                $sheet->getStyle('A' . $row->getRowIndex() . ':B' . $row->getRowIndex())->getFill()
                    ->setFillType(Fill::FILL_SOLID)->getStartColor()->setARGB('FFF3CD'); // Light Yellow/Orange
            }
        }

        // Format Angka & Border
        $sheet->getStyle('B6:B' . $lastRow)->getNumberFormat()->setFormatCode('"Rp "#,##0');
        $sheet->getStyle('A5:B' . $lastRow)->getBorders()->getAllBorders()->setBorderStyle(Border::BORDER_THIN);
        $sheet->getStyle('B5:B' . $lastRow)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT);

        return [];
    }
}
