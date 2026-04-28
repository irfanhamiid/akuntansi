<?php

namespace App\Exports;

use App\Models\JurnalItem;
use App\Models\PeriodeAkuntansi;
use App\Models\Perusahaan;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Fill;

class LabaRugiExport implements FromArray, WithStyles, ShouldAutoSize
{
    public function array(): array
    {
        $perusahaanId = Auth::user()->perusahaan_id;
        $perusahaan = Perusahaan::find($perusahaanId);
        $periode = PeriodeAkuntansi::where('perusahaan_id', $perusahaanId)
            ->where('status', 'open')
            ->first();

        if (!$periode) return [];

        $labaRugiData = JurnalItem::query()
            ->join('akuns', 'jurnal_items.akun_id', '=', 'akuns.id')
            ->join('kelompok_akuns', 'akuns.kelompok_id', '=', 'kelompok_akuns.id')
            ->join('jurnals', 'jurnal_items.jurnal_id', '=', 'jurnals.id')
            ->select(
                'akuns.kode',
                'akuns.nama_akun',
                'akuns.saldo_normal',
                'kelompok_akuns.nama_kelompok',
                DB::raw('SUM(debit) as total_debit'),
                DB::raw('SUM(kredit) as total_kredit')
            )
            ->where('jurnals.periode_id', $periode->id)
            ->whereIn('kelompok_akuns.id', [4, 5])
            ->groupBy('akuns.id', 'akuns.kode', 'akuns.nama_akun', 'akuns.saldo_normal', 'kelompok_akuns.nama_kelompok')
            ->get()
            ->map(function ($item) {
                $saldo = ($item->saldo_normal === 'kredit')
                    ? $item->total_kredit - $item->total_debit
                    : $item->total_debit - $item->total_kredit;

                return [
                    'kode_akun' => $item->kode . ' - ' . $item->nama_akun,
                    'tipe'      => strtolower($item->nama_kelompok),
                    'nilai'     => $saldo,
                ];
            });

        $pendapatan = $labaRugiData->where('tipe', 'pendapatan');
        $beban = $labaRugiData->where('tipe', 'beban');
        $totalP = $pendapatan->sum('nilai');
        $totalB = $beban->sum('nilai');
        $labaBersih = $totalP - $totalB;

        $data = [
            ['LAPORAN LABA RUGI'],
            [strtoupper($perusahaan->nama_perusahaan ?? '')],
            ['Periode ' . ($periode->nama_periode ?? '-')],
            [''],
            ['KODE & AKUN', 'NILAI'], // Table Header
            ['PENDAPATAN', '']
        ];

        foreach ($pendapatan as $p) {
            $data[] = ['    ' . $p['kode_akun'], $p['nilai']];
        }

        $data[] = ['TOTAL PENDAPATAN', $totalP];
        $data[] = ['']; // Spacer
        $data[] = ['BEBAN', ''];

        foreach ($beban as $b) {
            $data[] = ['    ' . $b['kode_akun'], abs($b['nilai'])];
        }

        $data[] = ['TOTAL BEBAN', abs($totalB)];
        $data[] = [$labaBersih >= 0 ? 'LABA BERSIH' : 'RUGI BERSIH', abs($labaBersih)];

        return $data;
    }

    public function styles(Worksheet $sheet)
    {
        $lastRow = $sheet->getHighestRow();

        // Header Styling (Center & Bold)
        $sheet->mergeCells('A1:B1');
        $sheet->mergeCells('A2:B2');
        $sheet->mergeCells('A3:B3');
        $sheet->getStyle('A1:A3')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle('A1:A3')->getFont()->setBold(true);

        $sheet->getStyle('A5:B5')->getFont()->setBold(true);
        $sheet->getStyle('A5:B5')->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setARGB('F8F9FA');

        foreach ($sheet->getRowIterator() as $row) {
            $cellValue = $sheet->getCell('A' . $row->getRowIndex())->getValue();

            if ($cellValue === 'PENDAPATAN') {
                $sheet->getStyle('A' . $row->getRowIndex())->getFont()->setColor(new \PhpOffice\PhpSpreadsheet\Style\Color('FF0000FF'))->setBold(true);
            }
            if ($cellValue === 'BEBAN') {
                $sheet->getStyle('A' . $row->getRowIndex())->getFont()->setColor(new \PhpOffice\PhpSpreadsheet\Style\Color('FFFF0000'))->setBold(true);
            }
            if (strpos($cellValue, 'TOTAL') !== false) {
                $sheet->getStyle('A' . $row->getRowIndex() . ':B' . $row->getRowIndex())->getFont()->setBold(true);
                $sheet->getStyle('A' . $row->getRowIndex() . ':B' . $row->getRowIndex())->getFill()
                    ->setFillType(Fill::FILL_SOLID)->getStartColor()->setARGB('E9ECEF');
            }
        }

        $sheet->getStyle('A' . $lastRow . ':B' . $lastRow)->getFont()->setBold(true)->setColor(new \PhpOffice\PhpSpreadsheet\Style\Color('FFFFFFFF'));
        $sheet->getStyle('A' . $lastRow . ':B' . $lastRow)->getFill()
            ->setFillType(Fill::FILL_SOLID)->getStartColor()->setARGB('FF212529'); // Dark Background

        $sheet->getStyle('B6:B' . $lastRow)->getNumberFormat()->setFormatCode('"Rp "#,##0');
        $sheet->getStyle('B5:B' . $lastRow)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT);

        return [];
    }
}
