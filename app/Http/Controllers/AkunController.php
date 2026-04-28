<?php

namespace App\Http\Controllers;

use App\Models\Akun;
use App\Models\KelompokAkun;
use App\Traits\HasDataTable;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use RealRashid\SweetAlert\Facades\Alert;

class AkunController extends Controller
{
    use HasDataTable;

    public function data(Request $request)
    {
        if ($request->ajax()) {
            $query = Akun::with('kelompok')
                ->where(function ($q) {
                    $q->where('perusahaan_id', Auth::user()->perusahaan_id)
                        ->orWhereNull('perusahaan_id');
                });
            return $this->dataTable(
                $query,
                [],
                function ($dataTable) {
                    return $dataTable->editColumn('action', function ($row) {
                        $buttons = '';

                        if ($row->perusahaan_id !== null) {
                            $buttons .= $this->renderAction([
                                'type'   => 'modal-edit',
                                'target' => 'editAkunModal',
                                'fetch'  => 'akun.show',
                            ], $row);

                            $buttons .= $this->renderAction([
                                'type' => 'delete',
                                'route' => 'akun.delete'
                            ], $row);
                        } else {
                            $buttons .= '<span class="badge bg-secondary">Akun Default</span>';
                        }

                        return $buttons;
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
        return view('akun.akun', [
            'kelompok' => KelompokAkun::all(),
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
        $perusahaanId = Auth::user()->perusahaan_id;
        $kelompokId = $request->kelompok_id;

        $lastKode = Akun::where('perusahaan_id', $perusahaanId)
            ->where('kelompok_id', $kelompokId)
            ->orderBy('kode', 'desc')
            ->value('kode');

        if ($lastKode) {
            $urutan = (int) substr($lastKode, -2);
            $urutan++;
        } else {
            $urutan = 1;
        }

        $urutan = str_pad($urutan, 2, '0', STR_PAD_LEFT);

        $kode = $kelompokId . $urutan;

        Akun::create([
            'kelompok_id'   => $kelompokId,
            'perusahaan_id' => $perusahaanId,
            'nama_akun'     => $request->nama_akun,
            'saldo_normal'  => $request->saldo_normal,
            'kode'          => $kode
        ]);

        Alert::success('Berhasil', 'Tambah data akun');
        return redirect()->route('akun.list');
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        return Akun::findOrFail($id);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Akun $akun)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        Akun::findOrFail($id)->update($request->all());
        Alert::success('Berhasil', 'Update data akun');
        return redirect()->route('akun.list');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        Akun::where('id', $id)->delete();
        Alert::success('Berhasil', 'Hapus data akun');
        return redirect()->route('akun.list');
    }
}
