<?php

namespace App\Http\Controllers;

use App\Exports\BukuBesarExport;
use App\Models\Akun;
use App\Models\JurnalItem;
use App\Models\PeriodeAkuntansi;
use App\Models\Perusahaan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Facades\Excel;
use Yajra\DataTables\DataTables;

class BukuBesarController extends Controller
{

    public function data(Request $request, $akunId)
    {
        if ($request->ajax()) {
            $perusahaanId = Auth::user()->perusahaan_id;
            $periode = PeriodeAkuntansi::where('perusahaan_id', $perusahaanId)
                ->where('status', 'open')
                ->first();

            if (!$periode) {
                return DataTables::of(collect([]))->make(true);
            }

            $akun = Akun::findOrFail($akunId);

            $saldoAwal = JurnalItem::join('jurnals', 'jurnals.id', '=', 'jurnal_items.jurnal_id')
                ->where('akun_id', $akunId)
                ->where('jurnals.tanggal', '<', $periode->tanggal_mulai)
                ->selectRaw('SUM(debit) as debit, SUM(kredit) as kredit')
                ->first();

            $query = JurnalItem::where('akun_id', $akunId)
                ->join('jurnals', 'jurnals.id', '=', 'jurnal_items.jurnal_id')
                ->join('akuns', 'akuns.id', '=', 'jurnal_items.akun_id')
                ->where('jurnals.periode_id', $periode->id)
                ->select(
                    'jurnal_items.debit',
                    'jurnal_items.kredit',
                    'jurnals.tanggal',
                    'jurnals.no_bukti',
                    'jurnals.keterangan',
                    'akuns.kode'
                )
                ->orderBy('jurnals.tanggal', 'asc');

            $saldo = 0;

            if ($akun->saldo_normal == 'debit') {
                $saldo = ($saldoAwal->debit ?? 0) - ($saldoAwal->kredit ?? 0);
            } else {
                $saldo = ($saldoAwal->kredit ?? 0) - ($saldoAwal->debit ?? 0);
            }

            return DataTables::of($query)
                ->addIndexColumn()
                ->editColumn('tanggal', function ($item) {
                    return \Carbon\Carbon::parse($item->tanggal)->locale('id')->translatedFormat('d F Y');
                })
                ->editColumn('debit', function ($item) {
                    return $item->debit > 0 ? number_format($item->debit, 0, ',', '.') : '';
                })
                ->editColumn('kredit', function ($item) {
                    return $item->kredit > 0 ? number_format($item->kredit, 0, ',', '.') : '';
                })
                ->addColumn('saldo', function ($item) use (&$saldo, $akun) {

                    if ($akun->saldo_normal == 'debit') {
                        $saldo += $item->debit;
                        $saldo -= $item->kredit;
                    } else {
                        $saldo += $item->kredit;
                        $saldo -= $item->debit;
                    }

                    return number_format($saldo, 0, ',', '.');
                })
                ->with([
                    'saldo_awal' => number_format($saldo, 0, ',', '.')
                ])
                ->make(true);
        }
    }

    public function index()
    {
        $perusahaan = Auth::user()->perusahaan_id;
        return view('laporan.buku_besar', [
            'akun'     => Akun::with('kelompok')->where('perusahaan_id', $perusahaan)->orWhereNull('perusahaan_id')->get(),
            'periode'  => PeriodeAkuntansi::where('perusahaan_id', $perusahaan)->where('status', 'open')->first(),
        ]);
    }

    public function show($akunId)
    {
        $akun = Akun::findOrFail($akunId);
        $perusahaan = Auth::user()->perusahaan_id;
        $periode = PeriodeAkuntansi::where('perusahaan_id', $perusahaan)->where('status', 'open')->first();
        return view('laporan.buku_besar_show', compact('akun', 'periode'));
    }

    public function export($akunId)
    {
        $akun = Akun::findOrFail($akunId);
        $perusahaan = Perusahaan::where('id', Auth::user()->perusahaan_id)->first();
        $periode = PeriodeAkuntansi::where('perusahaan_id', $perusahaan->id)->where('status', 'open')->first();
        return Excel::download(new BukuBesarExport($akunId), 'buku-besar-' . $akun->nama_akun . ' ' . $perusahaan->nama_perusahaan . ' periode ' . $periode->nama_periode . '.xlsx');
    }
}
