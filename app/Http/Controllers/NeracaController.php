<?php

namespace App\Http\Controllers;

use App\Exports\NeracaBalanceExport;
use App\Exports\NeracaSaldoExport;
use App\Models\Akun;
use App\Models\PeriodeAkuntansi;
use App\Models\Perusahaan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Facades\Excel;
use Yajra\DataTables\DataTables;

class NeracaController extends Controller
{
    public function data(Request $request)
    {
        $perusahaanId = Auth::user()->perusahaan_id;

        $periode = PeriodeAkuntansi::where('perusahaan_id', $perusahaanId)
            ->where('status', 'open')
            ->first();

        if (!$periode) {
            return DataTables::of(collect([]))->make(true);
        }

        $query = Akun::where('akuns.perusahaan_id', $perusahaanId)
            ->leftJoin('jurnal_items', 'akuns.id', '=', 'jurnal_items.akun_id')
            ->leftJoin('jurnals', function ($join) use ($periode) {
                $join->on('jurnals.id', '=', 'jurnal_items.jurnal_id')
                    ->where('jurnals.periode_id', '=', $periode->id);
            })
            ->selectRaw('
        akuns.nama_akun,
        akuns.kode,
        SUM(CASE WHEN jurnals.id IS NOT NULL THEN COALESCE(jurnal_items.debit, 0) ELSE 0 END) as total_debit,
        SUM(CASE WHEN jurnals.id IS NOT NULL THEN COALESCE(jurnal_items.kredit, 0) ELSE 0 END) as total_kredit
    ')
            ->groupBy('akuns.id', 'akuns.nama_akun', 'akuns.kode');

        return DataTables::of($query)
            ->addIndexColumn()
            ->editColumn('akun', function ($row) {
                return $row->nama_akun;
            })
            ->editColumn('debit', function ($row) {
                $saldo = $row->total_debit - $row->total_kredit;
                return $saldo > 0 ? number_format($saldo, 0, ',', '.') : '-';
            })
            ->editColumn('kredit', function ($row) {
                $saldo = $row->total_debit - $row->total_kredit;
                return $saldo < 0 ? number_format(abs($saldo), 0, ',', '.') : '-';
            })
            ->rawColumns(['akun'])
            ->make(true);
    }

    public function index()
    {
        $perusahaanId = Auth::user()->perusahaan_id;

        $periode = PeriodeAkuntansi::where('perusahaan_id', $perusahaanId)
            ->where('status', 'open')
            ->first();

        if (!$periode) {
            return view('laporan.kosong');
        }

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
            SUM(COALESCE(jurnal_items.kredit, 0)) as total_kredit
        ')
            ->groupBy('akuns.id', 'akuns.nama_akun', 'akuns.kode')
            ->orderBy('akuns.kode', 'asc')
            ->get();
        return view('laporan.neraca_saldo', compact('periode', 'neracaSaldo'));
    }

    public function balance()
    {
        $perusahaanId = Auth::user()->perusahaan_id;
        $periode = PeriodeAkuntansi::where('perusahaan_id', $perusahaanId)
            ->where('status', 'open')
            ->first();

        if (!$periode) {
            return view('laporan.kosong');
        }

        $akuns = Akun::with('kelompok')
            ->where('akuns.perusahaan_id', $perusahaanId)
            ->leftJoin('jurnal_items', 'akuns.id', '=', 'jurnal_items.akun_id')
            ->leftJoin('jurnals', function ($join) use ($periode) {
                $join->on('jurnals.id', '=', 'jurnal_items.jurnal_id')
                    ->where('jurnals.periode_id', '=', $periode->id);
            })
            ->selectRaw('
            akuns.kode,
            akuns.nama_akun,
            akuns.saldo_normal,
            akuns.kelompok_id,
            SUM(COALESCE(jurnal_items.debit, 0)) as t_debit,
            SUM(COALESCE(jurnal_items.kredit, 0)) as t_kredit
        ')
            ->groupBy('akuns.id', 'akuns.kode', 'akuns.nama_akun', 'akuns.saldo_normal', 'akuns.kelompok_id')
            ->get();

        $totalPendapatan = $akuns->where('kelompok_id', 4)->map(fn($a) => $a->t_kredit - $a->t_debit)->sum();
        $totalBeban = $akuns->where('kelompok_id', 5)->map(fn($a) => $a->t_debit - $a->t_kredit)->sum();
        $labaBersih = $totalPendapatan - $totalBeban;

        $aset = $akuns->where('kelompok_id', 1)->map(function ($a) {
            $a->saldo = $a->t_debit - $a->t_kredit;
            return $a;
        });

        $liabilitas = $akuns->where('kelompok_id', 2)->map(function ($a) {
            $a->saldo = $a->t_kredit - $a->t_debit;
            return $a;
        });

        $ekuitas = $akuns->where('kelompok_id', 3)->map(function ($a) {
            $a->saldo = $a->t_kredit - $a->t_debit;
            return $a;
        });

        $totalAset = $aset->sum('saldo');
        $totalLiabilitas = $liabilitas->sum('saldo');
        $totalEkuitas = $ekuitas->sum('saldo') + $labaBersih;

        return view('laporan.neraca_balance', compact(
            'periode',
            'aset',
            'liabilitas',
            'ekuitas',
            'totalAset',
            'totalLiabilitas',
            'totalEkuitas',
            'labaBersih'
        ));
    }

    public function exportSaldo()
    {
        $perusahaan = Perusahaan::where('id', Auth::user()->perusahaan_id)->first();
        $periode = PeriodeAkuntansi::where('perusahaan_id', $perusahaan->id)->where('status', 'open')->first();
        return Excel::download(new NeracaSaldoExport, 'neraca-saldo ' . $perusahaan->nama_perusahaan . ' periode ' . $periode->nama_periode . '.xlsx');
    }

    public function exportBalance()
    {
        $perusahaan = Perusahaan::where('id', Auth::user()->perusahaan_id)->first();
        $periode = PeriodeAkuntansi::where('perusahaan_id', $perusahaan->id)->where('status', 'open')->first();
        return Excel::download(new NeracaBalanceExport, 'laporan-neraca ' . $perusahaan->nama_perusahaan . ' periode ' . $periode->nama_periode . '.xlsx');
    }
}
