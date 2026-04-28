<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\PeriodeAkuntansi;
use Illuminate\Support\Facades\Auth;
use RealRashid\SweetAlert\Facades\Alert;
use App\Traits\HasDataTable;

class PeriodeAkuntansiController extends Controller
{
    use HasDataTable;

    public function data(Request $request)
    {
        if ($request->ajax()) {

            $query = PeriodeAkuntansi::query();
            $query->where('perusahaan_id', Auth::user()->perusahaan_id);

            return $this->dataTable(
                $query,
                [
                    [
                        'type'   => 'modal-edit',
                        'target' => 'editPeriodeModal',
                        'fetch'  => 'periode.show',
                    ],
                    ['type' => 'delete', 'route' => 'periode.delete'],
                ],
                function ($dt) {
                    return $dt
                        ->addColumn('tanggal_mulai', function ($row) {
                            return $row->tanggal_mulai ? \Carbon\Carbon::parse($row->tanggal_mulai)
                                ->locale('id')
                                ->translatedFormat('d F Y') : '-';
                        })
                        ->addColumn('tanggal_selesai', function ($row) {
                            return $row->tanggal_selesai ? \Carbon\Carbon::parse($row->tanggal_selesai)
                                ->locale('id')
                                ->translatedFormat('d F Y') : '-';
                        });
                }
            );
        }
    }
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('akun.periode');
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
        PeriodeAkuntansi::create([
            'perusahaan_id'     => Auth::user()->perusahaan_id,
            'nama_periode'      => $request->nama_periode,
            'tanggal_mulai'     => $request->tanggal_mulai,
            'tanggal_selesai'   => $request->tanggal_selesai,
            'status'            => $request->status,
        ]);
        Alert::success('Berhasil', 'Tambah data periode akuntansi');
        return redirect()->route('periode.list');
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        return PeriodeAkuntansi::findOrFail($id);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(PeriodeAkuntansi $periodeAkuntansi)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        PeriodeAkuntansi::findOrFail($id)->update($request->all());
        Alert::success('Berhasil', 'Update data periode akuntansi');
        return redirect()->route('periode.list');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        PeriodeAkuntansi::where('id', $id)->delete();
        Alert::success('Berhasil', 'Hapus data periode akuntansi');
        return redirect()->route('periode.list');
    }
}
