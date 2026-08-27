<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Setting;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Session;

class HomeController extends Controller
{
    /**
     * Show Home Page
     */
    public function index($company_name = null)
    {
        // Fetch setting specific to the context (Company or Global)
        if ($company_name) {
            // Company Context: Find settings for this specific company
            $setting = Setting::where('company_name', $company_name)
                ->whereNull('deleted_at')
                ->latest()
                ->first();
        } else {
            // Global Context: Find settings where company_name is NULL
            // (Super Admin settings are global and have no company_name attached)
            $setting = Setting::whereNull('company_name')
                ->whereNull('deleted_at')
                ->latest()
                ->first();
        }

        // Create a default empty setting object if none exists to prevent crashes
        if (!$setting) {
            $setting = new Setting();
            $setting->siteTitle = $company_name ?? 'Vehicle Management System';
            $setting->SiteMoto = 'Vehicle Management Portal';
            // Initialize basic counters to 0
            $setting->no_departments = 0;
            $setting->no_employees = 0;
            $setting->no_driver = 0;
            $setting->no_vehicles = 0;
            $setting->no_departmenheads = 0;
        }

        return view('pages.home', compact('setting', 'company_name'));
    }

    /**
     * Change Language
     */
    public function changeLanguage($lang)
    {
        // Supported languages
        $available = ['en', 'am', 'or'];

        // Validate language
        if (!in_array($lang, $available)) {
            $lang = 'en';
        }

        // Save language in session
        Session::put('locale', $lang);
        App::setLocale($lang);

        return redirect()->back();
    }
}
