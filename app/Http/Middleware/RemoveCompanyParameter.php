<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class RemoveCompanyParameter
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle(Request $request, Closure $next)
    {
        // Set URL default for company_name if user is authenticated as admin or super_admin
        // This fixes UrlGenerationException on global pages (like /admin-site/dashboard)
        $guards = ['admin', 'super_admin', 'vehicle_manager'];
        foreach ($guards as $guard) {
            if (\Illuminate\Support\Facades\Auth::guard($guard)->check()) {
                $user = \Illuminate\Support\Facades\Auth::guard($guard)->user();
                if ($user && isset($user->company_name) && !empty($user->company_name)) {
                    \Illuminate\Support\Facades\URL::defaults(['company_name' => $user->company_name]);
                    break;
                }
            }
        }

        if ($request->route() && $request->route()->hasParameter('company_name')) {
            $company_name = $request->route()->parameter('company_name');

            // Check if company exists (Approved & Created)
            // We skip this check if company_name is null (which can happen in optional routes)
            if ($company_name && !\App\Models\Bureau::where('name', $company_name)->exists()) {
                 abort(404);
            }

            // SECURITY CHECK: If user is logged in, they MUST belong to this company
            $all_guards = ['admin', 'director', 'employee', 'driver', 'department_head', 'vehicle_manager'];
            foreach ($all_guards as $g) {
                if (\Illuminate\Support\Facades\Auth::guard($g)->check()) {
                    $u = \Illuminate\Support\Facades\Auth::guard($g)->user();
                    if ($u && isset($u->company_name) && strtolower($u->company_name) !== strtolower($company_name)) {
                        // Cross-company access attempt detected
                        \Illuminate\Support\Facades\Auth::guard($g)->logout();
                        return redirect()->route('company.login', ['company_name' => $company_name])
                            ->with('error', 'You do not have permission to access this organization\'s portal.');
                    }
                }
            }

            \Illuminate\Support\Facades\URL::defaults(['company_name' => $company_name]);
            
            // Only forget for internal portal routes to avoid breaking legacy controllers.
            // Public and Auth routes should keep it.
            $routeName = $request->route()->getName();
            $internalPrefixes = ['admin.', 'director.', 'employee.', 'driver.', 'department.', 'fuel.', 'vehicle_manager.'];
            
            $isInternal = false;
            foreach ($internalPrefixes as $prefix) {
                if ($routeName && str_starts_with($routeName, $prefix)) {
                    $isInternal = true;
                    break;
                }
            }

            if ($isInternal) {
                $request->route()->forgetParameter('company_name');
            }
        }

        return $next($request);
    }
}
