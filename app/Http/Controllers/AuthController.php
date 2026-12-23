<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;

class AuthController extends Controller
{
    // Show login page
    public function showLogin(Request $request, $company_name = null)
    {
        $setting = (new UserController)->getSettingContext($company_name);
        
        // Context detection: If route name is company.login or company_name is present (and not admin-site), it's staff login
        $is_company_site = $request->routeIs('company.login') || ($company_name && $company_name !== 'admin-site');
        
        $view = $is_company_site ? 'user.login' : 'global.login';
        
        return view($view, compact('setting', 'is_company_site', 'company_name'));
    }

    // Handle login
    public function login(Request $request, $company_name = null)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        // Rate Limiting Key: email + IP address
        $throttleKey = Str::lower($request->input('email')) . '|' . $request->ip();

        if (RateLimiter::tooManyAttempts($throttleKey, 5)) {
            $seconds = RateLimiter::availableIn($throttleKey);
            return back()->with('error', 'Too many login attempts. Please try again in ' . $seconds . ' seconds.');
        }

        $credentials = $request->only('email', 'password');
        $remember = $request->has('remember');
        
        // Detect context: Is it the Global Admin site login?
        $loginType = $request->input('login_type');
        
        if ($loginType === 'admin') {
            $isGlobalSite = true;
        } elseif ($loginType === 'staff') {
            $isGlobalSite = false;
        } else {
            // Fallback: if company_name is provided, it's NOT the global site
            $isGlobalSite = !$company_name || $company_name === 'admin-site';
        }

        if ($isGlobalSite) {
            // GLOBAL SITE: Only Super Admin allowed
            if (Auth::guard('super_admin')->attempt($credentials, $remember)) {
                $request->session()->regenerate();
                $request->session()->put('last_activity', time());
                RateLimiter::clear($throttleKey);
                return redirect()->route('super_admin.dashboard');
            }

            // ADMIN Not allowed here - strict mode
            if (Auth::guard('admin')->attempt($credentials, $remember)) {
                Auth::guard('admin')->logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();
                RateLimiter::hit($throttleKey);
                return back()->with('error', 'Company Admins must login via their Company Page.');
            }
            
            RateLimiter::hit($throttleKey);
            return back()->with('error', 'Invalid username or password.');
        } else {
            // COMPANY SITE: Actors + Admin allowed
            $guards = [
                'admin'           => 'admin.dashboard',
                'director'        => 'director.dashboard',
                'employee'        => 'employee.dashboard',
                'driver'          => 'driver.dashboard',
                'department_head' => 'department.dashboard',
                'vehicle_manager' => 'vehicle_manager.dashboard'
            ];

            foreach ($guards as $guard => $routeName) {
                if (Auth::guard($guard)->attempt($credentials, $remember)) {
                    $user = Auth::guard($guard)->user();
                    
                    // SECURITY CHECK: Ensure user belongs to THIS company site
                    if (strtolower($user->company_name) === strtolower($company_name)) {
                        $request->session()->regenerate();
                        $request->session()->put('last_activity', time());
                        RateLimiter::clear($throttleKey);
                        return redirect()->route($routeName, ['company_name' => $user->company_name]);
                    } else {
                        // User exists but belongs to a different company
                        Auth::guard($guard)->logout();
                        $request->session()->invalidate();
                        $request->session()->regenerateToken();
                        RateLimiter::hit($throttleKey);
                        return back()->with('error', 'These credentials do not belong to this organization.');
                    }
                }
            }
            
            RateLimiter::hit($throttleKey);
            return back()->with('error', 'Invalid login credentials.');
        }
    }

    // Logout
    public function logout(Request $request)
    {
        $guards = ['super_admin', 'admin', 'director', 'employee', 'driver', 'department_head', 'vehicle_manager'];
        $company_name = null;
        $isAdmin = false;

        // Try to capture context before logout
        foreach ($guards as $guard) {
            if (Auth::guard($guard)->check()) {
                $user = Auth::guard($guard)->user();
                
                // Super Admin and Admin are redirected to global login
                if ($guard === 'super_admin' || $guard === 'admin') {
                    $isAdmin = true;
                }
                
                if (isset($user->company_name)) {
                    // Capture company_name for anyone who has it
                    $company_name = $user->company_name;
                }
                
                Auth::guard($guard)->logout();
            }
        }

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        // Redirect based on role type
        if ($isAdmin) {
            if ($company_name) {
                return redirect()->route('company.login', ['company_name' => $company_name]);
            }
            return redirect()->route('login'); 
        }

        if ($company_name) {
            return redirect()->route('company.login', ['company_name' => $company_name]);
        }

        // Context fallback based on URL segments if user session was already gone
        $segments = $request->segments();
        if (count($segments) >= 1 && !in_array($segments[0], ['admin', 'super-admin', 'admin-site', 'login', 'logout', 'api'])) {
             return redirect()->route('company.login', ['company_name' => $segments[0]]);
        }

        return redirect()->route('login');
    }
}
