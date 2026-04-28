<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Redirect;
use Illuminate\View\View;
use RealRashid\SweetAlert\Facades\Alert;

class ProfileController extends Controller
{
    /**
     * Display the user's profile form.
     */
    public function index()
    {
        $user = User::findOrfail(Auth::user()->id);
        return view('profile.index', compact('user'));
    }

    public function edit(Request $request): View
    {
        return view('profile.edit', [
            'user' => $request->user(),
        ]);
    }

    /**
     * Update the user's profile information.
     */
    public function update(ProfileUpdateRequest $request): RedirectResponse
    {
        $request->user()->fill($request->validated());

        if ($request->user()->isDirty('email')) {
            $request->user()->email_verified_at = null;
        }


        $request->user()->save();

        return Redirect::route('profile.edit')->with('status', 'profile-updated');
    }

    public function updates(Request $request, $id)
    {
        $user = User::findOrfail($id);
        if ($request->filled('password')) {
            $user->password = Hash::make($request->password);
        }

        if (request()->hasFile('file')) {

            if ($user->foto && file_exists(public_path('assets/images/' . $user->foto))) {
                unlink(public_path('assets/images/' . $user->foto));
            }

            $file = request()->file('file');
            $directory = public_path('assets/images');
            $namefile = time() . $file->getClientOriginalName();

            $file->move($directory, $namefile);

            $user->foto = $namefile;
        }

        $user->save();
        Alert::success('Berhasil', 'Memperbarui profile pengguna');
        return redirect()->route('profile');
    }

    /**
     * Delete the user's account.
     */
    public function destroy(Request $request): RedirectResponse
    {
        $request->validateWithBag('userDeletion', [
            'password' => ['required', 'current_password'],
        ]);

        $user = $request->user();

        Auth::logout();

        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return Redirect::to('/');
    }
}
