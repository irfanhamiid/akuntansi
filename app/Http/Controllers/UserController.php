<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use RealRashid\SweetAlert\Facades\Alert;
use Yajra\DataTables\Facades\DataTables;
use App\Traits\HasDataTable;
use Illuminate\Validation\Rules\Password;

class UserController extends Controller
{
    use HasDataTable;
    /**
     * Display a listing of the resource.
     */

    public function data(Request $request)
    {
        if ($request->ajax()) {

            $query = User::query();
            $query->where('role', 'admin');
            $query->where('perusahaan_id', Auth::user()->perusahaan_id);

            return $this->dataTable(
                $query,
                [
                    [
                        'type'   => 'modal-edit',
                        'target' => 'editUserModal',
                        'fetch'  => 'user.show',
                    ],
                    ['type' => 'delete', 'route' => 'user.delete'],
                ],
            );
        }
    }

    public function index()
    {
        return view('user.index');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('user.form', [
            'action' => route('user.store'),
            'btn'    => 'add',
            'title'  => 'Tambah Pengguna',
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama_pengguna' => 'required|string|max:255',
            'email'         => 'required|email|unique:users,email',
            'password' => [
                'required',
                Password::min(8)
                    ->letters()
                    ->numbers(),
            ],
        ]);

        User::create([
            'nama_pengguna' => $request->nama_pengguna,
            'email'         => $request->email,
            'password'      => Hash::make($request->password),
            'perusahaan_id' => Auth::user()->perusahaan_id,
            'role'          => 'admin',
            'is_verified'   => 1
        ]);

        Alert::success('Berhasil', 'Menambah data Admin');
        return redirect(route('user.list'));
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        return User::findOrFail($id);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        return view('user.form', [
            'action' => route('user.update', $id),
            'btn'    => 'edit',
            'title'  => 'Edit Data Pengguna',
            'data'   => User::find($id)
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $request->validate([
            'nama_pengguna' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $id,
            'password' => 'nullable|min:8',
        ]);

        $user->nama_pengguna = $request->nama_pengguna;
        $user->email = $request->email;

        if ($request->filled('password')) {
            $user->password = Hash::make($request->password);
        }

        $user->save();

        Alert::success('Berhasil', 'Update data Admin');
        return redirect()->route('user.list');
    }


    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        User::where('id', $id)->delete();
        Alert::success('Berhasil', 'Hapus data Admin');
        return redirect()->route('user.list');
    }
}
