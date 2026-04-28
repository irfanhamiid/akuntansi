<?php

namespace App\Http\Controllers\Auth;

use App\Models\User;
use Illuminate\Http\Request;
use App\Models\TokenVerifikasi;
use App\Http\Controllers\Controller;

class OtpController extends Controller
{

    public function index()
    {
        return view('auth.verify-email');
    }

    public function verify(Request $request)
    {
        $request->validate([
            'otp' => ['required', 'digits:6'],
        ]);

        $otp = TokenVerifikasi::where('user_id', auth()->id())
            ->where('kode_otp', $request->otp)
            ->where('expired_at', '>', now())
            ->first();

        if (!$otp) {
            return back()->withErrors([
                'otp' => 'OTP salah atau sudah kadaluarsa'
            ]);
        }

        User::where('id', auth()->id())
            ->update(['is_verified' => true]);


        $otp->delete();

        return redirect()->route('perusahaan.create');
    }
}
