<?php

namespace App\Exports;

use App\Models\Akun;
use App\Models\JurnalItem;
use App\Models\PeriodeAkuntansi;
use App\Models\Perusahaan;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use Carbon\Carbon;

class BukuBesarExport implements FromArray, WithStyles, ShouldAutoSize
{
    protected $akunId;

    public function __construct($akunId)
    {
        $this->akunId = $akunId;
    }

    public function array(): array
    {
        $perusahaanId = Auth::user()->perusahaan_id;
        $perusahaan = Perusahaan::find($perusahaanId);
        $periode = PeriodeAkuntansi::where('perusahaan_id', $perusahaanId)
            ->where('status', 'open')
            ->first();

        if (!$periode) return [];

        $akun = Akun::findOrFail($this->akunId);

        // 1. Hitung Saldo Awal (Transaksi sebelum tanggal mulai periode)
        $saldoAwalQuery = JurnalItem::join('jurnals', 'jurnals.id', '=', 'jurnal_items.jurnal_id')
            ->where('akun_id', $this->akunId)
            ->where('jurnals.tanggal', '<', $periode->tanggal_mulai)
            ->selectRaw('SUM(debit) as total_debit, SUM(kredit) as total_kredit')
            ->first();

        $saldoRunning = ($akun->saldo_normal == 'debit')
            ? ($saldoAwalQuery->total_debit ?? 0) - ($saldoAwalQuery->total_kredit ?? 0)
            : ($saldoAwalQuery->total_kredit ?? 0) - ($saldoAwalQuery->total_debit ?? 0);

        // 2. Ambil Data Transaksi Periode Berjalan
        $items = JurnalItem::where('akun_id', $this->akunId)
            ->join('jurnals', 'jurnals.id', '=', 'jurnal_items.jurnal_id')
            ->join('akuns', 'akuns.id', '=', 'jurnal_items.akun_id')
            ->where('jurnals.periode_id', $periode->id)
            ->select('jurnal_items.*', 'jurnals.tanggal', 'jurnals.no_bukti', 'jurnals.keterangan', 'akuns.kode')
            ->orderBy('jurnals.tanggal', 'asc')
            ->get();

        // 3. Susun Struktur Array untuk Excel
        $data = [];
        $data[] = ['BUKU BESAR'];
        $data[] = [strtoupper($perusahaan->nama_perusahaan ?? '')];
        $data[] = ['Periode ' . ($periode->nama_periode ?? '-')];
        $data[] = ['']; // Spacer

        $data[] = ['Nama Akun : ' . $akun->nama_akun, '', '', '', 'Akun : ' . $akun->kode];

        // Baris Saldo Awal
        $data[] = ['', '', '', '', 'SALDO AWAL', $saldoRunning];

        // Header Tabel
        $data[] = ['TANGGAL', 'KETERANGAN', 'NO AKUN', 'DEBIT', 'KREDIT', 'SALDO'];

        foreach ($items as $item) {
            // Update Saldo Running berdasarkan Saldo Normal
            if ($akun->saldo_normal == 'debit') {
                $saldoRunning += ($item->debit - $item->kredit);
            } else {
                $saldoRunning += ($item->kredit - $item->debit);
            }

            $data[] = [
                Carbon::parse($item->tanggal)->translatedFormat('d F Y'),
                $item->keterangan ?? '-',
                $item->kode,
                $item->debit > 0 ? $item->debit : 0,
                $item->kredit > 0 ? $item->kredit : 0,
                $saldoRunning
            ];
        }

        return $data;
    }

    public function styles(Worksheet $sheet)
    {
        $lastRow = $sheet->getHighestRow();

        $sheet->mergeCells('A1:F1');
        $sheet->mergeCells('A2:F2');
        $sheet->mergeCells('A3:F3');
        $sheet->getStyle('A1:A3')->getAlignment()->setHorizontal('center');
        $sheet->getStyle('A1:A3')->getFont()->setBold(true);

        $sheet->mergeCells('A5:D5');
        $sheet->mergeCells('E5:F5');
        $sheet->getStyle('E5')->getAlignment()->setHorizontal('right');
        $sheet->getStyle('A5:E5')->getFont()->setBold(true);

        $sheet->getStyle('E6:F6')->getFont()->setBold(true);

        $sheet->getStyle('A7:F7')->getFont()->setBold(true);
        $sheet->getStyle('A7:F7')->getAlignment()->setHorizontal('center');

        $sheet->getStyle('D6:F' . $lastRow)->getNumberFormat()->setFormatCode('#,##0');

        $sheet->getStyle('A7:F' . $lastRow)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);

        return [];
    }
}
