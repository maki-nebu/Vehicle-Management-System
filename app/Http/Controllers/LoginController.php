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
        $remember = $request->has('remember');

        // SUPER ADMIN LOGIN
        if (Auth::guard('super_admin')->attempt($credentials, $remember)) {
            $request->session()->regenerate();
            $request->session()->put('last_activity', time());
            return redirect()->route('admin.dashboard');
        }

        // ADMIN LOGIN
        if (Auth::guard('admin')->attempt($credentials, $remember)) {
            $request->session()->regenerate();
            $request->session()->put('last_activity', time());
            return redirect()->route('admin.dashboard');
        }

        // DIRECTOR LOGIN
        if (Auth::guard('director')->attempt($credentials, $remember)) {
            $request->session()->regenerate();
            $request->session()->put('last_activity', time());
            return redirect()->route('director.dashboard');
        }

        // DEPARTMENT HEAD LOGIN
        if (Auth::guard('department_head')->attempt($credentials, $remember)) {
            $request->session()->regenerate();
            $request->session()->put('last_activity', time());
            return redirect()->route('department.dashboard');
        }

        // EMPLOYEE LOGIN
        if (Auth::guard('employee')->attempt($credentials, $remember)) {
            $request->session()->regenerate();
            $request->session()->put('last_activity', time());
            return redirect()->route('employee.dashboard');
        }

        // DRIVER LOGIN
        if (Auth::guard('driver')->attempt($credentials, $remember)) {
            $request->session()->regenerate();
            $request->session()->put('last_activity', time());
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
