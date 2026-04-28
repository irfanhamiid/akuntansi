<?php

namespace App\Http\Controllers;

use App\Exports\LabaRugiExport;
use App\Models\JurnalItem;
use App\Models\PeriodeAkuntansi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;
use Yajra\DataTables\DataTables;

class LabaRugiController extends Controller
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

        $items = JurnalItem::with(['akun', 'jurnal'])
            ->whereHas('jurnal', function ($q) use ($periode) {
                $q->where('periode_id', $periode->id);
            })
            ->get();

        $grouped = $items->groupBy('akun_id')->map(function ($rows) {
            $akun = $rows->first()->akun;

            $totalDebit = $rows->sum('debit');
            $totalKredit = $rows->sum('kredit');

            $saldo = $akun->tipe === 'pendapatan'
                ? $totalKredit - $totalDebit
                : $totalDebit - $totalKredit;

            return [
                'kode'  => $akun->kode,
                'akun'  => $akun->nama_akun,
                'tipe'  => $akun->tipe,
                'nilai' => $saldo,
            ];
        });

        $labaRugi = $grouped->filter(function ($row) {
            return in_array($row['tipe'], ['pendapatan', 'beban']);
        });

        return DataTables::of($labaRugi)
            ->addIndexColumn()
            ->editColumn('pendapatan', function ($row) {
                return $row['tipe'] === 'pendapatan'
                    ? number_format($row['nilai'], 0, ',', '.')
                    : '-';
            })
            ->editColumn('beban', function ($row) {
                return $row['tipe'] === 'beban'
                    ? number_format($row['nilai'], 0, ',', '.')
                    : '-';
            })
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

        $labaRugi = JurnalItem::query()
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
                    'kode'  => $item->kode,
                    'akun'  => $item->nama_akun,
                    'tipe'  => strtolower($item->nama_kelompok),
                    'nilai' => $saldo,
                ];
            });
        $labaBersih = $data['total_p'] = $labaRugi->where('tipe', 'pendapatan')->sum('nilai');
        $totalBeban = $data['total_b'] = $labaRugi->where('tipe', 'beban')->sum('nilai');
        $data = [
            'periode'    => $periode,
            'pendapatan' => $labaRugi->where('tipe', 'pendapatan'),
            'beban'      => $labaRugi->where('tipe', 'beban'),
            'total_p'    => $labaRugi->where('tipe', 'pendapatan')->sum('nilai'),
            'total_b'    => $labaRugi->where('tipe', 'beban')->sum('nilai'),
            'laba_bersih' => $labaRugi->where('tipe', 'pendapatan')->sum('nilai') -
                $labaRugi->where('tipe', 'beban')->sum('nilai')
        ];

        return view('laporan.laba_rugi', $data);
    }

    public function export()
    {
        return Excel::download(new LabaRugiExport, 'laporan-laba-rugi.xlsx');
    }
}
