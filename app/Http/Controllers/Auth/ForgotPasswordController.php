<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Carbon\Carbon;

class ForgotPasswordController extends Controller
{
    public function showForgotForm() { return view('auth.forgot-password'); }

    public function sendResetLink(Request $request)
    {
        $request->validate(['username' => 'required|exists:users,username']);
        $token = Str::random(64);
        DB::table('password_reset_tokens')->updateOrInsert(
            ['username' => $request->username],
            ['token' => $token, 'created_at' => Carbon::now()]
        );
        return redirect()->route('password.reset', ['token' => $token, 'username' => $request->username])
            ->with('success', 'Silakan reset password Anda.');
    }

    public function showResetForm(Request $request)
    {
        return view('auth.reset-password', ['token' => $request->token, 'username' => $request->username]);
    }

    public function resetPassword(Request $request)
    {
        $request->validate([
            'token' => 'required',
            'username' => 'required|exists:users,username',
            'password' => 'required|min:6|confirmed',
        ]);

        $reset = DB::table('password_reset_tokens')
            ->where('username', $request->username)
            ->where('token', $request->token)->first();

        if (!$reset || Carbon::parse($reset->created_at)->addMinutes(60)->isPast()) {
            return back()->withErrors(['token' => 'Token tidak valid atau expired.']);
        }

        User::where('username', $request->username)->update(['password' => Hash::make($request->password)]);
        DB::table('password_reset_tokens')->where('username', $request->username)->delete();

        return redirect()->route('login')->with('success', 'Password berhasil direset!');
    }
}