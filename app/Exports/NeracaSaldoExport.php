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

class NeracaSaldoExport implements FromArray, WithStyles, ShouldAutoSize
{
    public function array(): array
    {
        $perusahaanId = Auth::user()->perusahaan_id;
        $perusahaan = Perusahaan::find($perusahaanId);
        $periode = PeriodeAkuntansi::where('perusahaan_id', $perusahaanId)
            ->where('status', 'open')
            ->first();

        if (!$periode) return [];

        $neracaSaldo = Akun::where('akuns.perusahaan_id', $perusahaanId)
            ->leftJoin('jurnal_items', 'akuns.id', '=', 'jurnal_items.akun_id')
            ->leftJoin('jurnals', function ($join) use ($periode) {
                $join->on('jurnals.id', '=', 'jurnal_items.jurnal_id')
                    ->where('jurnals.periode_id', '=', $periode->id);
            })
            ->selectRaw('
                akuns.nama_akun,
                akuns.kode,
                SUM(COALESCE(jurnal_items.debit, 0)) as total_debit,
                SUM(COALESCE(jurnal_items.kredit, 0)) as total_kredit,
                SUM(COALESCE(jurnal_items.debit, 0) - COALESCE(jurnal_items.kredit, 0)) as saldo
            ')
            ->groupBy('akuns.id', 'akuns.nama_akun', 'akuns.kode')
            ->orderBy('akuns.kode', 'asc')
            ->get();

        $data = [];


        $data[] = ['NERACA SALDO'];
        $data[] = [strtoupper($perusahaan->nama_perusahaan ?? '')];
        $data[] = ['Periode ' . ($periode->nama_periode ?? '-')];
        $data[] = [''];

        $data[] = ['Kode', 'Akun', 'Debit', 'Kredit'];

        $totalD = 0;
        $totalK = 0;

        foreach ($neracaSaldo as $row) {
            $debit = $row->saldo > 0 ? $row->saldo : 0;
            $kredit = $row->saldo < 0 ? abs($row->saldo) : 0;

            $totalD += $debit;
            $totalK += $kredit;

            $data[] = [
                $row->kode,
                $row->nama_akun,
                $debit ?: 0,
                $kredit ?: 0
            ];
        }

        $data[] = ['', 'TOTAL', $totalD, $totalK];

        return $data;
    }

    public function styles(Worksheet $sheet)
    {
        $lastRow = $sheet->getHighestRow();

        $sheet->mergeCells('A1:D1');
        $sheet->mergeCells('A2:D2');
        $sheet->mergeCells('A3:D3');
        $sheet->getStyle('A1:A3')->getAlignment()->setHorizontal('center');
        $sheet->getStyle('A1:A3')->getFont()->setBold(true);


        $sheet->getStyle('A5:D5')->getFont()->setBold(true);
        $sheet->getStyle('A5:D5')->getFill()
            ->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)
            ->getStartColor()->setARGB('F8F9FA');

        $sheet->getStyle('A' . $lastRow . ':D' . $lastRow)->getFont()->setBold(true);
        $sheet->getStyle('A' . $lastRow . ':D' . $lastRow)->getFill()
            ->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)
            ->getStartColor()->setARGB('E9ECEF');

        $sheet->getStyle('C6:D' . $lastRow)->getNumberFormat()->setFormatCode('#,##0');

        $sheet->getStyle('C6:D' . $lastRow)->getAlignment()->setHorizontal('right');
        $sheet->getStyle('B' . $lastRow)->getAlignment()->setHorizontal('center');

        $sheet->getStyle('A5:D' . $lastRow)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);

        return [];
    }
}
