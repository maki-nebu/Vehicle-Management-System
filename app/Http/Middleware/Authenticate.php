<?php

namespace App\Http\Middleware;

use Illuminate\Auth\Middleware\Authenticate as Middleware;
use Illuminate\Http\Request;

class Authenticate extends Middleware
{
    /**
     * Get the path the user should be redirected to when they are not authenticated.
     */
    protected function redirectTo(Request $request): ?string
    {
        if ($request->expectsJson()) {
            return null;
        }

        // Detect company context from the URL
        // Patterns: /{company_name}/dashboard, /{company_name}/requests, etc.
        $segments = $request->segments();
        
        if (count($segments) >= 1) {
            $firstSegment = $segments[0];
            
            // If the first segment is not a reserved platform keyword, it's likely a company name
            $reserved = ['admin', 'super-admin', 'admin-site', 'home', 'login', 'logout', 'register', 'api', 'localization', 'locale'];
            
            if (!in_array($firstSegment, $reserved)) {
                return route('company.login', ['company_name' => $firstSegment]);
            }
        }

        return route('login');
    }
}
