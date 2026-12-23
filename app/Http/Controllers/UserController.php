<?php

namespace App\Http\Controllers;

use App\Models\Setting;

class UserController extends Controller
{
    public function home(\Illuminate\Http\Request $request, $company_name = null)
    {
        $setting = $this->getSettingContext($company_name);
        $is_company_site = $company_name ? true : false;
        $view = $is_company_site ? 'user.home' : 'global.home';
        
        // Get site statistics based on context
        if ($is_company_site) {
            // Company-specific stats
            $site_stats = [
                'no_departments' => \App\Models\Department::where('company_name', $company_name)->count(),
                'no_employees' => \App\Models\DepartmentHead::where('company_name', $company_name)->count(),
                'no_drivers' => \App\Models\Driver::where('company_name', $company_name)->count(),
                'no_vehicles' => \App\Models\Car::where('company_name', $company_name)->count(),
                'no_experience' => $setting->no_experience ?? 15,
            ];
            $setting_sups = null;
        } else {
            // Global stats
            $site_stats = [
                'no_companies' => \DB::table('settings')->whereNotNull('company_name')->distinct('company_name')->count('company_name'),
                'no_projects' => $setting->no_projects ?? 150,
                'no_experts' => $setting->no_technicians ?? 50,
                'no_experience' => $setting->no_experience ?? 15,
            ];
            $setting_sups = $setting;
            
            if (!($setting instanceof \App\Models\SettingSup)) {
                $setting = new \App\Models\SettingSup([
                    'siteTitle' => 'Vehicle Management System',
                    'SiteMoto' => 'Global Fleet Management'
                ]);
            }
        }
        
        // Fetch dynamic content
        $drivers = \App\Models\Driver::where('company_name', $company_name)->take(4)->get();
        
        // Car Search Logic
        $carQuery = \App\Models\Car::where('company_name', $company_name);

        if ($request->filled('search_brand')) {
            $term = $request->search_brand;
            $carQuery->where(function($q) use ($term) {
                $q->where('name', 'like', '%' . $term . '%')
                  ->orWhere('plate_number', 'like', '%' . $term . '%')
                  ->orWhere('type', 'like', '%' . $term . '%');
            });
        }

        if ($request->filled('search_type')) {
            $carQuery->where('type', $request->search_type);
        }

        if ($request->filled('search_availability')) {
             $available = $request->search_availability == 'available' ? 1 : 0;
             $carQuery->where('is_available', $available);
        }

        $cars = $carQuery->get();
        
        return view($view, compact('setting', 'setting_sups', 'is_company_site', 'company_name', 'site_stats', 'drivers', 'cars'));
    }

    public function about($company_name = null)
    {
        $setting = $this->getSettingContext($company_name);
        $is_company_site = $company_name ? true : false;
        $view = $is_company_site ? 'user.about' : 'global.about';
        
        // Get site statistics based on context
        if ($is_company_site) {
            $site_stats = [
                'no_departments' => \App\Models\Department::where('company_name', $company_name)->count(),
                'no_employees' => \App\Models\DepartmentHead::where('company_name', $company_name)->count(),
                'no_drivers' => \App\Models\Driver::where('company_name', $company_name)->count(),
                'no_vehicles' => \App\Models\Car::where('company_name', $company_name)->count(),
                'no_experience' => $setting->no_experience ?? 15,
            ];
            $setting_sups = null;
        } else {
            $site_stats = [
                'no_companies' => \DB::table('settings')->whereNotNull('company_name')->distinct('company_name')->count('company_name'),
                'no_projects' => $setting->no_projects ?? 150,
                'no_experts' => $setting->no_technicians ?? 50,
                'no_experience' => $setting->no_experience ?? 15,
            ];
            $setting_sups = $setting;
        }
        
        return view($view, compact('setting', 'setting_sups', 'is_company_site', 'company_name', 'site_stats'));
    }

    public function contact($company_name = null)
    {
        $setting = $this->getSettingContext($company_name);
        $is_company_site = $company_name ? true : false;
        $view = $is_company_site ? 'user.contact' : 'global.contact';
        
        // Get site statistics based on context
        if ($is_company_site) {
            $site_stats = [];
            $setting_sups = null;
        } else {
            $site_stats = [];
            $setting_sups = $setting;
        }
        
        return view($view, compact('setting', 'setting_sups', 'is_company_site', 'company_name', 'site_stats'));
    }

    public function getSettingContext($company_name)
    {
        if ($company_name) {
            $company_name = trim($company_name);
            // Return company specific setting or default Setting (for company context)
            return Setting::whereRaw('LOWER(company_name) = ?', [mb_strtolower($company_name)])->first()
                ?? new Setting([
                    'company_name' => $company_name,
                    'siteTitle' => $company_name,
                    'primary_color' => '#1a1a2e',
                    'secondary_color' => '#f59e0b',
                    'header_color' => '#1a1a2e',
                    'footer_color' => '#1a1a2e',
                ]);
        }
        
        // Return Super Admin global setting (or create default)
        return \App\Models\SettingSup::first() ?? new \App\Models\SettingSup([
            'siteTitle' => 'Vehicle Management System',
            'SiteMoto' => 'Global Fleet Management'
        ]);
    }

    public function profile()
    {
        $user = \Illuminate\Support\Facades\Auth::user();
        $company_name = $user->company_name ?? null;
        $setting = $this->getSettingContext($company_name);
        return view('user.profile', compact('user', 'company_name', 'setting'));
    }

    public function updateProfile(\Illuminate\Http\Request $request)
    {
        $user = \Illuminate\Support\Facades\Auth::user();

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'password' => 'nullable|string|min:6|confirmed',
        ]);

        $user->name = $request->name;
        $user->email = $request->email;

        if ($request->filled('password')) {
            $user->password = \Illuminate\Support\Facades\Hash::make($request->password);
        }

        $user->save();

        return back()->with('success', 'Profile updated successfully.');
    }

    public function updateSecurity(\Illuminate\Http\Request $request)
    {
        $request->validate([
            'security_question' => 'required|string',
            'security_answer' => 'required|string',
        ]);

        $user = \Illuminate\Support\Facades\Auth::user();
        $user->update([
            'security_question' => $request->security_question,
            'security_answer' => \Illuminate\Support\Facades\Hash::make($request->security_answer),
        ]);

        return back()->with('success', 'Security question updated successfully.');
    }
}
