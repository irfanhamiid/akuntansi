<?php

namespace App\Http\Controllers;

use App\Exports\ArusKasExport;
use App\Models\Akun;
use App\Models\PeriodeAkuntansi;
use App\Models\Perusahaan;
use App\Models\JurnalItem; // Tambahkan ini
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Facades\Excel;

class ArusKasController extends Controller
{

    private function getArusKasData()
    {
        $perusahaanId = Auth::user()->perusahaan_id;
        $periode = PeriodeAkuntansi::where('perusahaan_id', $perusahaanId)
            ->where('status', 'open')
            ->first();

        if (!$periode) return null;

        $mutasiKas = JurnalItem::join('jurnals', 'jurnals.id', '=', 'jurnal_items.jurnal_id')
            ->where('jurnals.periode_id', $periode->id)
            ->whereIn('jurnal_items.akun_id', [1, 2])
            ->get();

        // 1. PENERIMAAN (KAS MASUK -> Debit di Kas/Bank)
        $penerimaanPelanggan = JurnalItem::join('jurnals', 'jurnals.id', '=', 'jurnal_items.jurnal_id')
            ->join('akuns', 'akuns.id', '=', 'jurnal_items.akun_id')
            ->where('jurnals.periode_id', $periode->id)
            ->where('akuns.kelompok_id', 4)
            ->sum('kredit');

        $totalKasMasuk = $mutasiKas->sum('debit');
        $penerimaanLainnya = $totalKasMasuk - $penerimaanPelanggan;

        // 2. PENGELUARAN (KAS KELUAR -> Kredit di Kas/Bank)
        $pembayaranBeban = JurnalItem::join('jurnals', 'jurnals.id', '=', 'jurnal_items.jurnal_id')
            ->join('akuns', 'akuns.id', '=', 'jurnal_items.akun_id')
            ->where('jurnals.periode_id', $periode->id)
            ->where('akuns.kelompok_id', 5)
            ->sum('debit');

        $totalKasKeluar = $mutasiKas->sum('kredit');
        $pembayaranLainnya = $totalKasKeluar - $pembayaranBeban;

        // 3. SALDO AWAL (Dari saldo akhir periode sebelumnya)
        $periodeLalu = PeriodeAkuntansi::where('perusahaan_id', $perusahaanId)
            ->where('tanggal_selesai', '<', $periode->tanggal_mulai)
            ->orderBy('tanggal_selesai', 'desc')
            ->first();

        $kasBankLalu = 0;
        if ($periodeLalu) {
            $saldoLalu = $this->getSaldoPerPeriode($perusahaanId, $periodeLalu->id);
            $kasBankLalu = $saldoLalu->whereIn('id', [1, 2])
                ->map(fn($a) => $a->t_debit - $a->t_kredit)
                ->sum();
        }

        $kasBersih = $totalKasMasuk - $totalKasKeluar;

        return [
            'periode' => $periode,
            'kasMasuk' => [
                'pelanggan' => $penerimaanPelanggan,
                'lainnya' => $penerimaanLainnya,
                'total' => $totalKasMasuk
            ],
            'kasKeluar' => [
                'beban' => $pembayaranBeban,
                'lainnya' => $pembayaranLainnya,
                'total' => $totalKasKeluar
            ],
            'kasBersih' => $kasBersih,
            'saldoAwalKas' => $kasBankLalu,
            'saldoAkhirKas' => $kasBankLalu + $kasBersih
        ];
    }

    public function index()
    {
        $data = $this->getArusKasData();

        if (!$data) {
            return view('laporan.kosong');
        }
        return view('laporan.arus_kas', $data);
    }

    public function export()
    {
        $data = $this->getArusKasData();
        if (!$data) return back()->with('error', 'Data tidak ditemukan');

        $perusahaan = Perusahaan::find(Auth::user()->perusahaan_id);

        return Excel::download(
            new ArusKasExport($data),
            'Laporan Arus Kas ' . $perusahaan->nama_perusahaan . '.xlsx'
        );
    }

    private function getSaldoPerPeriode($perusahaanId, $periodeId)
    {
        return Akun::where('akuns.perusahaan_id', $perusahaanId)
            ->leftJoin('jurnal_items', 'akuns.id', '=', 'jurnal_items.akun_id')
            ->leftJoin('jurnals', function ($join) use ($periodeId) {
                $join->on('jurnals.id', '=', 'jurnal_items.jurnal_id')
                    ->where('jurnals.periode_id', $periodeId);
            })
            ->selectRaw('akuns.id, akuns.nama_akun, akuns.kelompok_id, akuns.saldo_normal,
                    SUM(COALESCE(debit,0)) as t_debit, SUM(COALESCE(kredit,0)) as t_kredit')
            ->groupBy('akuns.id', 'akuns.nama_akun', 'akuns.kelompok_id', 'akuns.saldo_normal')
            ->get();
    }
}
