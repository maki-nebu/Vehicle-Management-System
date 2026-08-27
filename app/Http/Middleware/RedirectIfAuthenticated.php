<?php

namespace App\Http\Middleware;

use App\Providers\RouteServiceProvider;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class RedirectIfAuthenticated
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, string ...$guards): Response
    {
        $guards = empty($guards) ? [null] : $guards;
        $segments = $request->segments();
        $isCompanyContext = count($segments) >= 1 && !in_array($segments[0], ['admin', 'super-admin', 'admin-site', 'login', 'logout']);

        foreach ($guards as $guard) {
            if (Auth::guard($guard)->check()) {
                // Only redirect if the guard matches the context
                
                // Admin guards should only redirect when NOT in company context
                if (($guard === 'super_admin' || $guard === 'admin') && !$isCompanyContext) {
                    if ($guard === 'super_admin') return redirect()->route('super_admin.dashboard');
                    if ($guard === 'admin') return redirect()->route('admin.dashboard');
                }

                // Company guards should only redirect when IN company context
                if ($isCompanyContext) {
                    if ($guard === 'director') return redirect()->route('director.dashboard');
                    if ($guard === 'driver') return redirect()->route('driver.dashboard');
                    if ($guard === 'department_head') return redirect()->route('department.dashboard');

                    if ($guard === 'employee') return redirect()->route('employee.dashboard');
                }
                
                // If we are logged in but in the wrong context, we let it pass to the next middleware
                // (which shows the login form), allowing the user to log in to the other role too.
            }
        }

        return $next($request);
    }
}
