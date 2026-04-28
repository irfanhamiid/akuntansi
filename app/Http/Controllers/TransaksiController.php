<?php

namespace App\Http\Controllers;

use App\Models\Akun;
use App\Models\Jurnal;
use App\Models\JurnalItem;
use App\Models\PeriodeAkuntansi;
use App\Models\Transaksi;
use App\Traits\HasDataTable;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use RealRashid\SweetAlert\Facades\Alert;
use Yajra\DataTables\DataTables;

class TransaksiController extends Controller
{
    use HasDataTable;
    /**
     * Display a listing of the resource.
     */
    public function data(Request $request)
    {
        if ($request->ajax()) {
            $perusahaanId = Auth::user()->perusahaan_id;

            $periode = PeriodeAkuntansi::where('perusahaan_id', $perusahaanId)
                ->where('status', 'open')
                ->first();

            if (!$periode) {
                return DataTables::of(collect([]))->make(true);
            }

            $query = Transaksi::with([
                'jurnal.periode',
                'jurnal.items.akun'
            ])
                ->join('jurnals', 'jurnals.id', '=', 'transaksis.jurnal_id')
                ->where('transaksis.perusahaan_id', $perusahaanId)
                ->where('jurnals.periode_id', $periode->id)
                ->select('transaksis.*');

            return $this->dataTable(
                $query,
                [
                    [
                        'type'   => 'modal-edit',
                        'target' => 'editTransaksiModal',
                        'fetch'  => 'transaksi.show',
                    ],
                    ['type' => 'delete', 'route' => 'transaksi.delete'],
                ],
                function ($dt) {
                    return $dt
                        ->addColumn('tanggal', function ($row) {
                            return $row->jurnal ? \Carbon\Carbon::parse($row->jurnal->tanggal)
                                ->locale('id')
                                ->translatedFormat('d F Y') : '-';
                        })
                        ->addColumn('akun', function ($row) {
                            $item = $row->jurnal?->items->firstWhere('debit', '>', 0)
                                ?? $row->jurnal?->items->first();
                            return $item?->akun?->nama_akun ?? '-';
                        })
                        ->addColumn('keterangan', function ($row) {
                            return $row->jurnal->keterangan ?? '-';
                        })
                        ->addColumn('nominal', function ($row) {
                            $item = $row->jurnal?->items->firstWhere('debit', '>', 0)
                                ?? $row->jurnal?->items->firstWhere('kredit', '>', 0);

                            $amount = $item ? ($item->debit > 0 ? $item->debit : $item->kredit) : 0;
                            return number_format($amount, 0, ',', '.');
                        })
                        ->editColumn('tipe', function ($row) {
                            return ucfirst($row->tipe ?? 'Penyesuaian');
                        })
                        ->rawColumns(['tipe', 'action']);
                }
            );
        }
    }

    public function index()
    {
        $perusahaan = Auth::user()->perusahaan_id;
        return view('transaksi.list', [
            'akun'     => Akun::where('perusahaan_id', $perusahaan)->orWhereNull('perusahaan_id')->get(),
            'akun_sumber'     => Akun::where('perusahaan_id', $perusahaan)->get(),
            'periode'  => PeriodeAkuntansi::where('perusahaan_id', $perusahaan)->where('status', 'open')->first()
        ]);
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
        $perusahaan = Auth::user()->perusahaan_id;

        $periode = PeriodeAkuntansi::where('perusahaan_id', $perusahaan)
            ->where('status', 'open')
            ->firstOrFail();

        if (!is_array($request->akun_sumber) || count($request->akun_sumber) < 2) {
            Alert::error('Gagal', 'Minimal harus ada 2 akun transaksi');
            return redirect()->back();
        }

        $totalDebit = array_sum(str_replace('.', '', $request->debit));
        $totalKredit = array_sum(str_replace('.', '', $request->kredit));

        if ($totalDebit != $totalKredit) {
            Alert::error('Gagal', 'Jumlah Debit dan Kredit tidak balance!');
            return redirect()->back()->withInput();
        }

        $jurnal = Jurnal::create([
            'perusahaan_id' => $perusahaan,
            'periode_id'    => $periode->id,
            'tanggal'       => $request->tanggal,
            'no_bukti'      => $request->no_bukti,
            'keterangan'    => $request->keterangan,
        ]);

        foreach ($request->akun_sumber as $key => $akunId) {
            $debit  = str_replace('.', '', $request->debit[$key] ?? 0);
            $kredit = str_replace('.', '', $request->kredit[$key] ?? 0);

            if ($debit > 0 || $kredit > 0) {
                JurnalItem::create([
                    'jurnal_id' => $jurnal->id,
                    'akun_id'   => $akunId,
                    'debit'     => $debit,
                    'kredit'    => $kredit,
                ]);
            }
        }
        Transaksi::create([
            'perusahaan_id' => $perusahaan,
            'jurnal_id'     => $jurnal->id,
            'created_by'    => Auth::user()->id,
        ]);

        Alert::success('Berhasil', 'Menambah data transaksi');
        return redirect()->route('transaksi.list');
    }


    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $transaksi = Transaksi::with(['jurnal.items'])->findOrFail($id);

        return response()->json($transaksi);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Transaksi $transaksi)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $transaksi = Transaksi::findOrFail($id);
        $jurnal = Jurnal::findOrFail($transaksi->jurnal_id);

        $jurnal->update([
            'tanggal' => $request->tanggal,
            'no_bukti' => $request->no_bukti,
            'keterangan' => $request->keterangan,
        ]);

        $jurnal->items()->delete();

        foreach ($request->akun_sumber as $key => $akunId) {
            $debit  = str_replace('.', '', $request->debit[$key] ?? 0);
            $kredit = str_replace('.', '', $request->kredit[$key] ?? 0);

            if ($debit > 0 || $kredit > 0) {
                JurnalItem::create([
                    'jurnal_id' => $jurnal->id,
                    'akun_id'   => $akunId,
                    'debit'     => $debit,
                    'kredit'    => $kredit,
                ]);
            }
        }

        Alert::success('Berhasil', 'Mengubah data transaksi');
        return redirect()->route('transaksi.list');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $transaksi = Transaksi::findOrFail($id);
        Jurnal::where('id', $transaksi->jurnal_id)->delete();
        JurnalItem::where('jurnal_id', $transaksi->jurnal_id)->delete();
        $transaksi->delete();
        Alert::success('Berhasil', 'Hapus data transaksi');
        return redirect()->route('transaksi.list');
    }
}
