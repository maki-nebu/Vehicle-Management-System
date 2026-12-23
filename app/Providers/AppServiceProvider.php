<?php

namespace App\Providers;

use App\Models\Setting;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;

use Illuminate\Pagination\Paginator;

class AppServiceProvider extends ServiceProvider
{
    public function register()
    {
        //
    }

    public function boot()
    {
        Paginator::useBootstrapFive();
        // --------------------------------------------------------------------------
        // DYNAMIC SESSION ISOLATION
        // --------------------------------------------------------------------------
        // If we're not running in console, separate Admin and Company sessions
        if (!$this->app->runningInConsole()) {
            $request = request();
            $segments = $request->segments();
            
            // Context Detection: 
            // Global/Admin = /admin, /super-admin, /admin-site, /login, /logout, /
            // Company = /{company_name}/*
            $isGlobal = true;
            if (count($segments) >= 1) {
                $first = $segments[0];
                $reserved = ['admin', 'super-admin', 'admin-site', 'login', 'logout', 'api', 'register', 'password', 'identify', 'verify-question', 'reset-password-question', 'locale', 'localization'];
                if (!in_array($first, $reserved) && !empty($first)) {
                    $isGlobal = false;
                }
                
                // CRITICAL FIX: If we are at /login, /locale, or /localization
                // we need to determine if we should use the Global or Company session based on where the user came from.
                if (in_array($first, ['login', 'locale', 'localization', 'logout'])) {
                    if ($first === 'login' && $request->input('login_type') === 'staff') {
                        $isGlobal = false;
                    } else {
                        // Check referer to see if the user is in a Company context
                        $referer = $request->headers->get('referer');
                        if ($referer) {
                            $refererPath = parse_url($referer, PHP_URL_PATH);
                            $refererSegments = array_filter(explode('/', $refererPath));
                            if (!empty($refererSegments)) {
                                $refFirst = reset($refererSegments);
                                // If the referer's first segment is not a reserved global word, it's a company name
                                if (!in_array($refFirst, $reserved)) {
                                    $isGlobal = false;
                                }
                            }
                        }
                    }
                }

                // Special case for root '/' which is global site
                if (empty($segments)) {
                    $isGlobal = true;
                }
            }

            if ($isGlobal) {
                config(['session.cookie' => 'vms_admin_session']);
                // Set default guard for Super Admin context
                if (count($segments) >= 1 && $segments[0] === 'super-admin') {
                    config(['auth.defaults.guard' => 'super_admin']);
                }
            } else {
                config(['session.cookie' => 'vms_company_session']);
                // Set default guard based on company portal context
                // URL: /{company}/{role}/...
                if (count($segments) >= 2) {
                    $roleSegment = $segments[1];
                    $guardMap = [
                        'admin'          => 'admin',
                        'director'       => 'director',
                        'driver'         => 'driver',
                        'department'     => 'department_head',

                        'employee'       => 'employee',
                        'vehicle-manager'=> 'vehicle_manager',
                    ];
                    
                    if (isset($guardMap[$roleSegment])) {
                        config(['auth.defaults.guard' => $guardMap[$roleSegment]]);
                        // Also force the resolver for Auth::user()
                        auth()->shouldUse($guardMap[$roleSegment]);
                    }
                }
            }
        }

        // Share the correct settings based on context
        View::composer('*', function ($view) {
            /** @var \Illuminate\Routing\Route|null $route */
            $route = request()->route();
            $companyNameFromRoute = $route ? $route->parameter('company_name') : null;
            
            // Fallback: If route parameter is forgotten by middleware, check the first segment
            if (empty($companyNameFromRoute)) {
                $segments = request()->segments();
                if (count($segments) >= 1) {
                    $firstSegment = $segments[0];
                    // Verify it's not a reserved platform segment
                    $reserved = ['admin', 'admin-site', 'super-admin', 'login', 'logout', 'api', 'localization', 'locale'];
                    if (!in_array($firstSegment, $reserved)) {
                        $companyNameFromRoute = $firstSegment;
                    }
                }
            }
            
            $setting = null;
            $global_setting = null;
            try {
                // Determine Global Setting (SettingSup)
                $global_setting = \App\Models\SettingSup::first();
                if (!$global_setting) {
                    // Fallback to legacy master record if SettingSup is empty
                    $global_setting = Setting::whereNull('company_name')->first();
                }

                if (empty($companyNameFromRoute)) {
                    // GLOBAL/SYSTEM CONTEXT
                    // We always show Global Branding ($global_setting) on global pages.
                    // If we need the company context for a logged-in admin's dashboard, 
                    // that is handled within the admin-specific controllers/views.
                    $setting = $global_setting;
                } else {
                    // COMPANY CONTEXT: only this bureau's record. Never another bureau's branding.
                    $setting = Setting::whereRaw('LOWER(company_name) = ?', [mb_strtolower($companyNameFromRoute)])->first();
                    if (!$setting) {
                        $setting = (object) [
                            'company_name' => $companyNameFromRoute,
                            'siteTitle' => $companyNameFromRoute,
                            'SiteMoto' => '',
                            'sitedescription' => '',
                            'primary_color' => '#1a1a2e',
                            'secondary_color' => '#f59e0b',
                            'header_color' => '#1a1a2e',
                            'footer_color' => '#1a1a2e',
                            'font_color' => '#334155',
                        ];
                    }
                }
                
                // If still null, create a dummy object to prevent errors
                if (!$global_setting) {
                    $global_setting = (object)['siteTitle' => 'Vehicle Management'];
                }

                // DYNAMIC STATISTICS CALCULATION
                // We use the context-specific company name if available
                $cName = $companyNameFromRoute ?: ($setting->company_name ?? null);
                
                if ($cName && $setting) {
                    $stats = [
                        'no_departments' => \App\Models\Department::where('company_name', $cName)->count(),
                        'no_employees'   => \App\Models\Employee::where('company_name', $cName)->count(),
                        'no_drivers'     => \App\Models\Driver::where('company_name', $cName)->count(),
                        'no_vehicles'    => \App\Models\Car::count(), 
                    ];

                    // Merge stats into $view separately, do not overwrite $setting properties
                    // to allow admins to edit their manual settings.
                    $view->with('site_stats', $stats);
                } else {
                    // For Global context, we prioritize platform-level statistics
                    // As requested: Companies, Projects, Experts, Experience
                    $view->with('site_stats', [
                        'no_companies'   => $global_setting->no_clients ?? 0,
                        'no_projects'    => $global_setting->no_projects ?? 0,
                        'no_experts'     => $global_setting->no_technicians ?? 0,
                        'no_experience'  => $global_setting->no_experience ?? 0,
                        'no_vehicles'    => $global_setting->no_vehicles ?? 0,
                    ]);
                }

            } catch (\Exception $e) {
                // Prevent infinite loop
            }

            $view->with('global_setting', $global_setting);
            
            // Share the context-specific setting
            $view->with('setting', $setting ?? (object) array_merge([
                'siteTitle'        => $global_setting->siteTitle ?? 'Vehicle Management System',
                'SiteMoto'         => $global_setting->SiteMoto ?? 'Operational Excellence',
                'logo_transparent' => $global_setting->logo_transparent ?? '',
                'logo_white'       => $global_setting->logo_white ?? '',
                'logo_footer'      => $global_setting->logo_footer ?? '',
                'favicon'          => $global_setting->favicon ?? '',
                'keywords'         => $global_setting->keywords ?? '',
                'sitedescription'  => $global_setting->sitedescription ?? '',
                'no_technicians'   => $global_setting->no_technicians ?? 0,
                'no_clients'       => $global_setting->no_clients ?? 0,
                'no_projects'      => $global_setting->no_projects ?? 0,
                'no_experience'    => $global_setting->no_experience ?? 0,
                'no_social'        => $global_setting->no_social ?? 0,
                'footer_note'      => $global_setting->footer_note ?? '',
                'contact_note'     => $global_setting->contact_note ?? '',
                'about_image'      => $global_setting->about_image ?? '',
                'carousel_bg_1'    => $global_setting->carousel_bg_1 ?? '',
                'carousel_img_1'   => $global_setting->carousel_img_1 ?? '',
                'carousel_bg_2'    => $global_setting->carousel_bg_2 ?? '',
                'carousel_img_2'   => $global_setting->carousel_img_2 ?? '',
                'fact_bg_image'    => $global_setting->fact_bg_image ?? '',
                'primary_color'    => $global_setting->primary_color ?? '#1a1a2e',
                'secondary_color'  => $global_setting->secondary_color ?? '#f59e0b',
                'header_color'     => $global_setting->header_color ?? '#1a1a2e',
                'footer_color'     => $global_setting->footer_color ?? '#1a1a2e',
                'font_color'       => $global_setting->font_color ?? '#334155',
            ], [
                'no_departments' => 0,
                'no_employees'   => 0,
                'no_drivers'     => 0,
                'no_vehicles'    => 0,
            ]));
            $view->with('company_name', $companyNameFromRoute);
        });

        // Share pending company requests with Super Admin sidebars
        View::composer(['layouts.partials.super._sidebar', 'layouts.partials.super._sidebar_right'], function ($view) {
             if (class_exists(\App\Models\CompanyRequest::class)) {
                 $pendingCompanyRequests = \App\Models\CompanyRequest::where('status', 'Pending')->latest()->get();
                 $pendingComplaints = \App\Models\Complaint::where('complainer_type', 'App\Models\Admin')
                                                           ->where('status', 'pending')
                                                           ->latest()
                                                           ->get();
                 
                 $view->with('pendingCompanyRequests', $pendingCompanyRequests)
                      ->with('pendingComplaints', $pendingComplaints);
             }
        });

        // Share counts for Admin sidebar badges
        View::composer(['layouts.partials.admin._sidebar', 'layouts.partials.admin._sidebar_right', 'layouts.partials.vehicle_manager._sidebar', 'layouts.partials.vehicle_manager._sidebar_right'], function ($view) {
            if (auth()->guard('admin')->check() || auth()->guard('vehicle_manager')->check()) {
                $user = auth()->guard('admin')->user() ?: auth()->guard('vehicle_manager')->user();
                
                $companyName = $user->company_name ?? null;

                // 1. Director Requests
                // Requests that are NOT from a Dept Head (so from Director or direct Employee?)
                // We should check if the requester belongs to this company
                $directorRequestCount = \App\Models\VehicleRequest::whereNull('department_head_id')
                    ->where('status', 'pending');
                    
                if ($companyName) {
                    $directorRequestCount->whereHas('director', function($q) use ($companyName) {
                        $q->where('company_name', $companyName);
                    });
                }
                $directorRequestCount = $directorRequestCount->count();

                // 2. Department Head Requests
                $deptHeadRequestCount = \App\Models\VehicleRequest::whereNotNull('department_head_id')
                    ->where('status', 'pending');
                
                if ($companyName) {
                    $deptHeadRequestCount->whereHas('departmentHead', function($q) use ($companyName) {
                         $q->where('company_name', $companyName);
                    });
                }
                $deptHeadRequestCount = $deptHeadRequestCount->count();

                // 3. Employee Requests
                $employeeRequestCount = \App\Models\EmployeeRequest::where(function($q) {
                        $q->where('dept_head_status', 'approved')
                          ->orWhere('is_urgent', true);
                    })
                    ->where('status', 'pending');
                
                if ($companyName) {
                     $employeeRequestCount->whereHas('employee', function($q) use ($companyName) {
                         $q->where('company_name', $companyName);
                     });
                }
                $employeeRequestCount = $employeeRequestCount->count();

                // Total for "Receive Requests"
                $totalReceiveCount = $deptHeadRequestCount + $employeeRequestCount;
                
                // 4. Complaints
                $unrepliedComplaintsCount = \App\Models\Complaint::whereDoesntHave('replies');
                if ($companyName) {
                    $unrepliedComplaintsCount->where('company_name', $companyName);
                }
                $unrepliedComplaintsCount = $unrepliedComplaintsCount->count();
                
                // 5. Replied Reports (Based on Reports table)
                $repliedReportsCount = \App\Models\Report::where('company_name', $companyName)
                    ->whereNotNull('reply')
                    ->where('reply_read', false)
                    ->count();
                
                // 6. Pending Fuel Requests
                $pendingFuelCount = \App\Models\FuelRequest::where('status', 'pending');
                if ($companyName) {
                    $pendingFuelCount->where('company_name', $companyName);
                }
                $pendingFuelCount = $pendingFuelCount->count();
                
                // 7. Unread Notifications
                $unreadNotificationsCount = \App\Helpers\NotificationHelper::unreadCount();

                $view->with([
                    'directorRequestCount'     => $directorRequestCount,
                    'deptHeadRequestCount'     => $deptHeadRequestCount,
                    'employeeRequestCount'     => $employeeRequestCount,
                    'totalReceiveCount'        => $totalReceiveCount,
                    'unrepliedComplaintsCount' => $unrepliedComplaintsCount,
                    'repliedReportsCount'      => $repliedReportsCount,
                    'pendingFuelCount'         => $pendingFuelCount,
                    'unreadNotificationsCount' => $unreadNotificationsCount,
                ]);
            }
        });
    }
}