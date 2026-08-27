<?php

namespace App\Http\Controllers\Employee;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class ProfileController extends Controller
{
    public function edit()
    {
        $user = Auth::guard('employee')->user();
        return view('employee.profile', compact('user'));
    }

    public function update(Request $request)
    {
        $user = Auth::guard('employee')->user();

        $request->validate([
            'password' => 'required|string|min:6|confirmed',
        ]);

        if ($request->filled('password')) {
            $user->password = Hash::make($request->password);
            $user->save();
            return redirect()->route('employee.profile')->with('success', 'Password updated successfully.');
        }

        return redirect()->route('employee.profile');
    }

    public function updateSecurity(Request $request)
    {
        $request->validate([
            'security_question' => 'required|string',
            'security_answer' => 'required|string',
        ]);

        $user = Auth::guard('employee')->user();
        $user->update([
            'security_question' => $request->security_question,
            'security_answer' => Hash::make($request->security_answer),
        ]);

        return back()->with('success', 'Security question updated successfully.');
    }
}