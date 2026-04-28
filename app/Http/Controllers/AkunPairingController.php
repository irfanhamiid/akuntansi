<?php

namespace App\Http\Controllers;

use App\Models\Akun;
use App\Models\AkunPairing;
use Illuminate\Http\Request;
use App\Traits\HasDataTable;
use Illuminate\Support\Facades\Auth;
use RealRashid\SweetAlert\Facades\Alert;

class AkunPairingController extends Controller
{
    use HasDataTable;
    /**
     * Display a listing of the resource.
     */
    public function data(Request $request)
    {
        if ($request->ajax()) {
            $query = AkunPairing::with('akun_transaksi','akun_sumber')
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
                                'target' => 'editPairingModal',
                                'fetch'  => 'pairing.show',
                            ], $row);

                            $buttons .= $this->renderAction([
                                'type' => 'delete',
                                'route' => 'pairing.delete'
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

    public function index()
    {
        return view('akun.pairing', [
            'akun' => Akun::all(),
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
        AkunPairing::create([
            'perusahaan_id'   => $perusahaanId,
            'akun_transaksi' => $request->akun_transaksi,
            'akun_sumber'     => $request->akun_sumber,
        ]);

        Alert::success('Berhasil', 'Pairing akun');
        return redirect()->route('pairing.list');
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        return AkunPairing::findOrFail($id);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(AkunPairing $akunPairing)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        AkunPairing::findOrFail($id)->update($request->all());
        Alert::success('Berhasil', 'Update data pairing akun');
        return redirect()->route('pairing.list');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        AkunPairing::where('id', $id)->delete();
        Alert::success('Berhasil', 'Hapus data pairing akun');
        return redirect()->route('pairing.list');
    }
}
