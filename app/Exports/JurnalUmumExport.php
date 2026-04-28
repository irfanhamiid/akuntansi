<?php

namespace App\Exports;

use App\Models\JurnalItem;
use App\Models\PeriodeAkuntansi;
use App\Models\Perusahaan;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use Carbon\Carbon;

class JurnalUmumExport implements FromArray, WithStyles, ShouldAutoSize
{
    public function array(): array
    {
        $perusahaanId = Auth::user()->perusahaan_id;
        $perusahaan = Perusahaan::find($perusahaanId);
        $periode = PeriodeAkuntansi::where('perusahaan_id', $perusahaanId)
            ->where('status', 'open')
            ->first();

        if (!$periode) return [];

        $items = JurnalItem::with('akun')
            ->join('jurnals', 'jurnals.id', '=', 'jurnal_items.jurnal_id')
            ->where('jurnals.periode_id', $periode->id)
            ->orderBy('jurnals.tanggal', 'asc')
            ->orderBy('jurnals.id', 'asc')
            ->select('jurnal_items.*', 'jurnals.tanggal', 'jurnals.no_bukti', 'jurnals.keterangan')
            ->get()
            ->groupBy('jurnal_id');

        $data = [];

        $data[] = [strtoupper($perusahaan->nama_perusahaan ?? 'PERUSAHAAN')];
        $data[] = ['JURNAL UMUM'];
        $data[] = ['Periode ' . ($periode->nama_periode ?? '-')];
        $data[] = [''];

        $data[] = ['Tanggal', 'No Bukti', 'Akun', '', 'Kode Akun', 'Debit', 'Kredit'];

        foreach ($items as $jurnalId => $entries) {
            $first = true;
            $count = count($entries);
            $keterangan = "";

            foreach ($entries as $index => $item) {
                $keterangan = $item->keterangan;

                $data[] = [
                    $first ? Carbon::parse($item->tanggal)->translatedFormat('d F Y') : '',
                    $first ? $item->no_bukti : '',
                    $item->debit > 0 ? $item->akun->nama_akun : '',
                    $item->kredit > 0 ? $item->akun->nama_akun : '',
                    $item->akun->kode ?? '-',
                    $item->debit > 0 ? $item->debit : 0,
                    $item->kredit > 0 ? $item->kredit : 0,
                ];
                $first = false;
            }

            $data[] = ['', '', '(' . $keterangan . ')', '', '', '', ''];
        }

        return $data;
    }

    public function styles(Worksheet $sheet)
    {
        // Styling Header Laporan
        $sheet->mergeCells('A1:G1');
        $sheet->mergeCells('A2:G2');
        $sheet->mergeCells('A3:G3');
        $sheet->mergeCells('C5:D5');

        $styleHeader = [
            'alignment' => ['horizontal' => 'center'],
            'font' => ['bold' => true]
        ];

        $sheet->getStyle('A1:A3')->applyFromArray($styleHeader);
        $sheet->getStyle('A5:G5')->applyFromArray($styleHeader);

        $lastRow = $sheet->getHighestRow();
        $sheet->getStyle('A5:G'.$lastRow)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);

        $sheet->getStyle('F6:G'.$lastRow)->getNumberFormat()->setFormatCode('#,##0');

        return [];
    }
}
