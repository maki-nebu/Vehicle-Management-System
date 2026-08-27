<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function doLogin(Request $request)
    {
        $credentials = $request->only('email', 'password');

        // SUPER ADMIN LOGIN
        if (Auth::guard('super_admin')->attempt($credentials)) {
            return redirect()->route('admin.dashboard');
        }

        // ADMIN LOGIN
        if (Auth::guard('admin')->attempt($credentials)) {
            return redirect()->route('admin.dashboard');
        }

        // DIRECTOR LOGIN
        if (Auth::guard('director')->attempt($credentials)) {
            return redirect()->route('director.dashboard');
        }

        // DEPARTMENT HEAD LOGIN
        if (Auth::guard('department_head')->attempt($credentials)) {
            return redirect()->route('department.dashboard');
        }

        // EMPLOYEE LOGIN
        if (Auth::guard('employee')->attempt($credentials)) {
            return redirect()->route('employee.dashboard');
        }

        // DRIVER LOGIN
        if (Auth::guard('driver')->attempt($credentials)) {
            return redirect()->route('driver.dashboard');
        }



        return back()->with('error', 'Invalid email or password.');
    }

    public function logout()
    {
        Auth::logout();
        return redirect()->route('login');
    }
}
