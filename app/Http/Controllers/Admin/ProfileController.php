<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class ProfileController extends Controller
{
    public function index()
    {
        $admin = Auth::user();
        return view('admin.profile.index', compact('admin'));
    }

    public function update(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'password' => 'nullable|string|min:8|confirmed',
            'profile_photo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        if ($request->filled('password')) {
            $user->password = Hash::make($request->password);
        }

        if ($request->hasFile('profile_photo')) {
            // Delete old photo if it exists
            if ($user->profile_photo) {
                \App\Support\ProfilePhoto::delete($user->profile_photo);
            }
            // Store new photo
            $path = \App\Support\ProfilePhoto::store($request->file('profile_photo'), 'profiles/admins');
            $user->profile_photo = $path;
        }

        $user->save();

        return redirect()->route('admin.profile.index')->with('success', 'Profile updated successfully.');
    }

    public function updateSecurity(Request $request)
    {
        $request->validate([
            'security_question' => 'required|string|max:255',
            'security_answer' => 'required|string|max:255',
        ]);

        $user = Auth::user();
        $user->update([
            'security_question' => $request->security_question,
            'security_answer' => Hash::make($request->security_answer),
        ]);

        return back()->with('success', 'Security question updated successfully.');
    }
}
