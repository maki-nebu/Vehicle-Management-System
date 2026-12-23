<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class UpdateLastActivity
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Update last activity timestamp on every authenticated request
        $guards = ['super_admin', 'admin', 'director', 'employee', 'driver', 'department_head', 'vehicle_manager'];
        
        foreach ($guards as $guard) {
            if (Auth::guard($guard)->check()) {
                // Update last activity time in session
                $request->session()->put('last_activity', time());

                // Track bureau-level system activity (throttled every 5 minutes)
                if ($guard !== 'super_admin') {
                    $user = Auth::guard($guard)->user();
                    $companyName = $user->company_name ?? null;
                    $lastSync = $request->session()->get('last_bureau_activity_sync', 0);
                    if ($companyName && (time() - $lastSync) >= 300) {
                        \App\Models\Admin::where('company_name', $companyName)
                            ->update(['last_activity_at' => now()]);
                        $request->session()->put('last_bureau_activity_sync', time());
                    }
                }
                break;
            }
        }

        return $next($request);
    }
}
