<?php

namespace App\Http\Controllers\Super;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\Mail;
use App\Models\SuperAdmin;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class ForgotPasswordController extends Controller
{
    public function showLinkRequestForm()
    {
        return view('auth.passwords.email');
    }

    public function sendResetLinkEmail(Request $request)
    {
        $request->validate(['email' => 'required|email']);

        $user = SuperAdmin::where('email', $request->email)->first();

        if (!$user) {
            return back()->withErrors(['email' => 'We can\'t find a user with that e-mail address.']);
        }

        // Create Token
        $token = Str::random(60);

        DB::table('password_reset_tokens')->updateOrInsert(
            ['email' => $request->email],
            [
                'email' => $request->email,
                'token' => $token, // Store plain token for simplicity in this custom implementation or use Hash::make($token) if using standard Laravel
                'created_at' => Carbon::now()
            ]
        );

        // Send Email
        // We will use a custom Mailable for full control
        try {
             Mail::send('emails.password_reset', ['token' => $token, 'email' => $request->email], function($message) use($request){
                 $message->to($request->email);
                 $message->subject('Reset Password Notification');
             });
        } catch (\Exception $e) {
             return back()->withErrors(['email' => 'Failed to send email: ' . $e->getMessage()]);
        }

        return back()->with('status', 'We have e-mailed your password reset link!');
    }
}
