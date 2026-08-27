<?php

namespace App\Http\Controllers\Super;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use App\Models\SuperAdmin;
use Illuminate\Support\Facades\Auth;

class ResetPasswordController extends Controller
{
    public function showResetForm($token)
    {
        return view('auth.passwords.reset', ['token' => $token, 'email' => request()->email]);
    }

    public function reset(Request $request)
    {
        $request->validate([
            'token' => 'required',
            'email' => 'required|email',
            'password' => 'required|confirmed|min:8',
        ]);

        // Validate Token
        $passwordReset = DB::table('password_reset_tokens')
            ->where('email', $request->email)
            ->where('token', $request->token)
            ->first();

        if (!$passwordReset) {
            return back()->withErrors(['email' => 'Invalid token!']);
        }
        
        // Check expiration (60 mins)
        if (now()->diffInMinutes($passwordReset->created_at) > 60) {
             return back()->withErrors(['email' => 'Token expired!']);
        }

        $user = SuperAdmin::where('email', $request->email)->first();

        if (!$user) {
            return back()->withErrors(['email' => 'User not found!']);
        }

        $user->update([
            'password' => Hash::make($request->password)
        ]);

        // Delete Token
        DB::table('password_reset_tokens')->where('email', $request->email)->delete();

        return redirect()->route('login')->with('status', 'Your password has been reset!');
    }
}
