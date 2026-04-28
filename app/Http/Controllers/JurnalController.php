<?php

namespace App\Http\Controllers;

use App\Exports\JurnalUmumExport;
use App\Models\Jurnal;
use App\Models\JurnalItem;
use App\Models\PeriodeAkuntansi;
use App\Models\Perusahaan;
use App\Traits\HasDataTable;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Facades\Excel;
use Yajra\DataTables\Facades\DataTables;

class JurnalController extends Controller
{
    use HasDataTable;

    public function jurnalUmumData(Request $request)
    {
        if ($request->ajax()) {
            $perusahaanId = Auth::user()->perusahaan_id;

            $periode = PeriodeAkuntansi::where('perusahaan_id', $perusahaanId)
                ->where('status', 'open')
                ->first();

            if (!$periode) {
                return DataTables::of(collect([]))->make(true);
            }

            $query = JurnalItem::with(['akun'])
                ->join('jurnals', 'jurnals.id', '=', 'jurnal_items.jurnal_id')
                ->where('jurnals.periode_id', $periode->id)
                ->orderBy('jurnals.tanggal', 'asc')
                ->orderBy('jurnals.id', 'asc')
                ->select([
                    'jurnal_items.*',
                    'jurnals.tanggal',
                    'jurnals.no_bukti',
                    'jurnals.keterangan',
                ]);

            return DataTables::of($query)
                ->addIndexColumn()
                ->editColumn('tanggal', function ($row) {
                    return $row->tanggal
                        ? \Carbon\Carbon::parse($row->tanggal)
                        ->locale('id')
                        ->translatedFormat('d F Y')
                        : '-';
                })
                ->addColumn('no_bukti', fn($row) => $row->no_bukti ?? '-')
                ->addColumn('akun', fn($row) => $row->akun->nama_akun ?? '-')
                ->addColumn('kode', fn($row) => $row->akun->kode ?? '-')
                ->editColumn('debit', fn($row) => $row->debit > 0 ? number_format($row->debit, 0, ',', '.') : '-')
                ->editColumn('kredit', fn($row) => $row->kredit > 0 ? number_format($row->kredit, 0, ',', '.') : '-')
                ->addColumn('keterangan', fn($row) => $row->keterangan ?? '-')
                ->rawColumns(['debit', 'kredit'])
                ->make(true);
        }
    }

    public function index()
    {
        $perusahaan = Auth::user()->perusahaan_id;
        return view('laporan.jurnal_umum', [
            'periode'  => PeriodeAkuntansi::where('perusahaan_id', $perusahaan)->where('status', 'open')->first()
        ]);
    }

    public function export()
    {
        $perusahaan = Perusahaan::where('id',Auth::user()->perusahaan_id)->first();
        $periode = PeriodeAkuntansi::where('perusahaan_id',$perusahaan->id)->where('status','open')->first();
        return Excel::download(new JurnalUmumExport, 'jurnal-umum '.$perusahaan->nama_perusahaan.' periode '.$periode->nama_periode.'.xlsx');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(Jurnal $jurnal)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Jurnal $jurnal)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Jurnal $jurnal)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Jurnal $jurnal)
    {
        //
    }
}
