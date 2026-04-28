<?php

namespace App\Http\Controllers;

use App\Models\Akun;
use App\Models\JurnalItem;
use App\Models\PeriodeAkuntansi;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class HomeController extends Controller
{
    public function index()
    {
        $perusahaanId = Auth::user()->perusahaan_id;
        $tahunSekarang = date('Y');

        $periode = PeriodeAkuntansi::where('perusahaan_id', $perusahaanId)
            ->where('status', 'open')
            ->first();

        if (!$periode) {
            return view('index', [
                'perusahaan'          => Auth::user()->perusahaan,
                'totalSaldo'          => 0,
                'hasilPendapatan'     => 0,
                'hasilBeban'          => 0,
                'dataChartPendapatan' => array_fill(0, 12, 0),
                'dataChartBeban'      => array_fill(0, 12, 0),
                'hasilLaba'           => 0,
                'label'               => "Periode Belum Dibuka",
                'transaksi'           => collect([]) // Kirim collection kosong agar @foreach di view tidak error
            ]);
        }


        $akun = Akun::where('nama_akun', 'Kas')
            ->where('perusahaan_id', $perusahaanId)
            ->first();

        if (!$akun) {
            $totalSaldo = 0;
        } else {
            $saldoAwal = JurnalItem::join('jurnals', 'jurnals.id', '=', 'jurnal_items.jurnal_id')
                ->where('akun_id', $akun->id)
                ->where('jurnals.tanggal', '<', $periode->tanggal_mulai)
                ->selectRaw('SUM(debit) as total_debit, SUM(kredit) as total_kredit')
                ->first();

            $mutasi = JurnalItem::join('jurnals', 'jurnals.id', '=', 'jurnal_items.jurnal_id')
                ->where('akun_id', $akun->id)
                ->where('jurnals.periode_id', $periode->id)
                ->selectRaw('SUM(debit) as total_debit, SUM(kredit) as total_kredit')
                ->first();

            $saDebit  = $saldoAwal->total_debit ?? 0;
            $saKredit = $saldoAwal->total_kredit ?? 0;
            $mDebit   = $mutasi->total_debit ?? 0;
            $mKredit  = $mutasi->total_kredit ?? 0;

            $totalSaldo = ($akun->saldo_normal == 'debit')
                ? ($saDebit - $saKredit) + ($mDebit - $mKredit)
                : ($saKredit - $saDebit) + ($mKredit - $mDebit);
        }

        $perusahaan = Auth::user()->perusahaan;

        $totalPendapatan = DB::table('kelompok_akuns')
            ->join('akuns', 'akuns.kelompok_id', '=', 'kelompok_akuns.id')
            ->join('jurnal_items', 'jurnal_items.akun_id', '=', 'akuns.id')
            ->join('jurnals', 'jurnals.id', '=', 'jurnal_items.jurnal_id')
            ->where('kelompok_akuns.nama_kelompok', 'Pendapatan')
            ->where('akuns.perusahaan_id', $perusahaanId)
            ->where('jurnals.periode_id', $periode->id)
            ->selectRaw('SUM(jurnal_items.kredit) - SUM(jurnal_items.debit) as total')
            ->first();

        $hasilPendapatan = $totalPendapatan->total ?? 0;

        $totalBeban = DB::table('kelompok_akuns')
            ->join('akuns', 'akuns.kelompok_id', '=', 'kelompok_akuns.id')
            ->join('jurnal_items', 'jurnal_items.akun_id', '=', 'akuns.id')
            ->join('jurnals', 'jurnals.id', '=', 'jurnal_items.jurnal_id')
            ->where('kelompok_akuns.nama_kelompok', 'Beban')
            ->where('akuns.perusahaan_id', $perusahaanId)
            ->where('jurnals.periode_id', $periode->id)
            ->selectRaw('SUM(jurnal_items.debit) - SUM(jurnal_items.kredit) as total')
            ->first();

        $hasilBeban = $totalBeban->total ?? 0;

        $pendapatanBulanan = DB::table('jurnal_items')
            ->join('jurnals', 'jurnals.id', '=', 'jurnal_items.jurnal_id')
            ->join('akuns', 'akuns.id', '=', 'jurnal_items.akun_id')
            ->join('kelompok_akuns', 'kelompok_akuns.id', '=', 'akuns.kelompok_id')
            ->where('kelompok_akuns.nama_kelompok', 'Pendapatan')
            ->where('akuns.perusahaan_id', $perusahaanId)
            ->whereYear('jurnals.tanggal', $tahunSekarang)
            ->selectRaw('MONTH(jurnals.tanggal) as bulan, SUM(jurnal_items.kredit - jurnal_items.debit) as total')
            ->groupBy('bulan')
            ->pluck('total', 'bulan')->all();

        $bebanBulanan = DB::table('jurnal_items')
            ->join('jurnals', 'jurnals.id', '=', 'jurnal_items.jurnal_id')
            ->join('akuns', 'akuns.id', '=', 'jurnal_items.akun_id')
            ->join('kelompok_akuns', 'kelompok_akuns.id', '=', 'akuns.kelompok_id')
            ->where('kelompok_akuns.nama_kelompok', 'Beban')
            ->where('akuns.perusahaan_id', $perusahaanId)
            ->whereYear('jurnals.tanggal', $tahunSekarang)
            ->selectRaw('MONTH(jurnals.tanggal) as bulan, SUM(jurnal_items.debit - jurnal_items.kredit) as total')
            ->groupBy('bulan')
            ->pluck('total', 'bulan')->all();

        $dataChartPendapatan = [];
        $dataChartBeban = [];
        for ($i = 1; $i <= 12; $i++) {
            $dataChartPendapatan[] = $pendapatanBulanan[$i] ?? 0;
            $dataChartBeban[] = $bebanBulanan[$i] ?? 0;
        }

        $hasilLaba = $hasilPendapatan - $hasilBeban;
        $label = ($hasilPendapatan >= $hasilBeban) ? "Laba Bersih" : "Rugi Bersih";

        $transaksi = DB::table('jurnal_items as ji')
            ->join('jurnals as j', 'j.id', '=', 'ji.jurnal_id')
            ->join('akuns as a', 'a.id', '=', 'ji.akun_id')
            ->select(
                'j.tanggal',
                'j.keterangan',
                // Tentukan tipe berdasarkan posisi debit/kredit pada akun Kas/Bank
                DB::raw("CASE WHEN ji.debit > 0 THEN 'pemasukan' ELSE 'pengeluaran' END as tipe"),
                // Ambil nominal mutasinya
                DB::raw("CASE WHEN ji.debit > 0 THEN ji.debit ELSE ji.kredit END as nominal")
            )
            ->whereIn('ji.akun_id', [1, 2]) // ID 1 & 2 diasumsikan Kas dan Bank
            ->where('j.periode_id', $periode->id)
            ->orderBy('j.tanggal', 'desc')
            ->orderBy('j.id', 'desc')
            ->limit(10)
            ->get();

        return view('index', compact('perusahaan', 'totalSaldo', 'hasilPendapatan', 'hasilBeban', 'dataChartPendapatan', 'dataChartBeban', 'hasilLaba', 'label', 'transaksi'));
    }
}
