<?php

namespace App\Http\Controllers\Super;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class ProfileController extends Controller
{
    public function show()
    {
        $admin = Auth::guard('super_admin')->user();
        return view('super_admin.profile.index', compact('admin'));
    }

    public function update(Request $request)
    {
        $admin = Auth::guard('super_admin')->user();

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:super_admins,email,' . $admin->id,
        ]);

        $admin->update([
            'name' => $request->name,
            'email' => $request->email,
        ]);

        return back()->with('success', 'Profile updated successfully!');
    }

    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required',
            'new_password' => 'required|min:8|confirmed',
        ]);

        $admin = Auth::guard('super_admin')->user();

        if (!Hash::check($request->current_password, $admin->password)) {
            return back()->withErrors(['current_password' => 'Current password is incorrect']);
        }

        $admin->update([
            'password' => Hash::make($request->new_password),
        ]);

        return back()->with('success', 'Password changed successfully!');
    }

    public function updateImage(Request $request)
    {
        $request->validate([
            'profile_image' => 'required|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $admin = Auth::guard('super_admin')->user();

        // Delete old image if exists
        if ($admin->profile_image && file_exists(public_path('uploads/profile_images/' . $admin->profile_image))) {
            unlink(public_path('uploads/profile_images/' . $admin->profile_image));
        }

        // Upload new image
        $imageName = time() . '.' . $request->profile_image->extension();
        $request->profile_image->move(public_path('uploads/profile_images'), $imageName);

        $admin->update([
            'profile_image' => $imageName,
        ]);

        return back()->with('success', 'Profile image updated successfully!');
    }
    public function updateSecurity(Request $request)
    {
        $request->validate([
            'security_question' => 'required|string|max:255',
            'security_answer' => 'required|string|max:255',
        ]);

        $admin = Auth::guard('super_admin')->user();

        $admin->update([
            'security_question' => $request->security_question,
            'security_answer' => Hash::make($request->security_answer),
        ]);

        return back()->with('success', 'Security question updated successfully!');
    }
}
