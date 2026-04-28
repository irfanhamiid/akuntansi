<?php

namespace App\Http\Controllers;

use App\Models\Perusahaan;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;
use RealRashid\SweetAlert\Facades\Alert;

class PerusahaanController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $perusahaanId = Auth::user()->perusahaan_id;
        $perusahaan = Perusahaan::find($perusahaanId);
        return view('dashboard',compact('perusahaan'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('auth.company');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama_perusahaan' => ['required'],
            'tanggal_mulai_usaha' => ['required'],
        ]);
        $perusahaan = Perusahaan::create([
            'nama_perusahaan'       => $request->nama_perusahaan,
            'tanggal_mulai_usaha'   => $request->tanggal_mulai_usaha,
            'mata_uang'             => $request->mata_uang,
        ]);
        User::where('id', auth()->id())
            ->update(['perusahaan_id' => $perusahaan->id]);
        return redirect()->route('dashboard');
    }

    /**
     * Display the specified resource.
     */
    public function show(Perusahaan $perusahaan)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Perusahaan $perusahaan)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'logo' => 'nullable|image|mimes:jpg,jpeg,png,svg,webp|max:2048'
        ]);

        $perusahaan = Perusahaan::findOrFail($id);

        $perusahaan->nama_perusahaan = $request->nama_perusahaan;
        $perusahaan->nama_aplikasi = $request->nama_aplikasi;
        $perusahaan->tanggal_mulai_usaha = $request->tanggal_mulai_usaha;
        $perusahaan->mata_uang = $request->mata_uang;

        if ($request->hasFile('logo')) {

            if ($perusahaan->logo && File::exists(public_path($perusahaan->logo))) {
                File::delete(public_path($perusahaan->logo));
            }

            $file = $request->file('logo');

            $filename = uniqid() . '.' . $file->getClientOriginalExtension();

            $file->move(public_path('assets/images/company'), $filename);

            $perusahaan->logo = 'assets/images/company/' . $filename;
        }

        $perusahaan->save();

        Alert::success('Berhasil', 'Memperbarui detail perusahaan');
        return redirect()->route('dashboard');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Perusahaan $perusahaan)
    {
        //
    }
}
