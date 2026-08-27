<?php

namespace App\Http\Controllers\Super;

use App\Http\Controllers\Controller;
use App\Models\SettingSup;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

class SettingController extends Controller
{
    public function index()
    {
        // Fetch or create the single record for Super Admin settings
        $setting = SettingSup::firstOrCreate([], [
            'siteTitle' => 'Vehicle Management System', 
            'SiteMoto' => 'Regional Fleet Management'
        ]);
        
        return view('super_admin.settings.index', compact('setting'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'siteTitle' => 'nullable|string',
            'siteTitle_am' => 'nullable|string',
            'SiteMoto' => 'nullable|string',
            'siteMoto_am' => 'nullable|string',
            'no_technicians' => 'nullable|numeric',
            'no_clients' => 'nullable|numeric',
            'no_projects' => 'nullable|numeric',
            'no_experience' => 'nullable|numeric',
            'no_social' => 'nullable|numeric',
            'no_vehicles' => 'nullable|numeric',
            'no_departments' => 'nullable|numeric',
            'no_driver' => 'nullable|numeric',
            'no_departmenheads' => 'nullable|numeric',
            'no_employees' => 'nullable|numeric',
        ]);

        $setting = SettingSup::first();
        if (!$setting) {
            $setting = new SettingSup();
        }

        // Handle image uploads
        $slug = $request->siteTitle ? Str::slug($request->siteTitle) : 'global-site';
        $now  = Carbon::now()->toDateString();
        
        $imageFields = [
            'logo_transparent', 'logo_white', 'logo_footer', 'favicon', 
            'about_image', 'fact_bg_image', 
            'carousel_bg_1', 'carousel_img_1', 
            'carousel_bg_2', 'carousel_img_2',
            'feature_1_icon', 'feature_2_icon', 'feature_3_icon', 'feature_4_icon'
        ];
        
        foreach ($imageFields as $field) {
            if ($request->hasFile($field)) {
                $file = $request->file($field);
                $name = $slug . '-' . $now . '-' . uniqid() . '.' . $file->getClientOriginalExtension();

                if (!file_exists(public_path('uploads/Setting'))) {
                    mkdir(public_path('uploads/Setting'), 0777, true);
                }

                $file->move(public_path('uploads/Setting'), $name);
                $setting->$field = $name;
            }
        }

        // Get all relevant fields
        $data = $request->only([
            'siteTitle', 'siteTitle_am', 'SiteMoto', 'siteMoto_am', 'sitedescription', 'sitedescription_am', 'keywords', 'keywords_am', 'google_map',
            'phone', 'emailInfo', 'about_note', 'footer_note',
            'vision', 'mission', 'objectives', 'values', 'focuses',
            'about_note_am', 'footer_note_am', 'vision_am', 'mission_am', 'objectives_am', 'values_am', 'focuses_am',
            'about_note_or', 'footer_note_or', 'vision_or', 'mission_or', 'objectives_or', 'values_or', 'focuses_or',
            'facebook', 'instagram', 'youtube', 'telegram', 'twitter', 'whatsapp',
            'no_technicians', 'no_clients', 'no_projects', 'no_experience', 'no_social', 'no_vehicles', 'no_departments', 'no_driver', 'no_departmenheads', 'no_employees',
            'primary_color', 'secondary_color', 'header_color', 'footer_color', 'font_color',
            'feature_1_title', 'feature_1_desc', 'feature_1_title_am', 'feature_1_desc_am',
            'feature_2_title', 'feature_2_desc', 'feature_2_title_am', 'feature_2_desc_am',
            'feature_3_title', 'feature_3_desc', 'feature_3_title_am', 'feature_3_desc_am',
            'feature_4_title', 'feature_4_desc', 'feature_4_title_am', 'feature_4_desc_am',
            'welcome_title', 'welcome_desc'
        ]);

        // Ensure numeric fields are 0 if empty/null to avoid database errors
        $numericFields = [
            'no_technicians', 'no_clients', 'no_projects', 'no_experience', 
            'no_social', 'no_vehicles', 'no_departments', 'no_driver', 
            'no_departmenheads', 'no_employees'
        ];
        
        foreach ($numericFields as $field) {
            if (array_key_exists($field, $data)) {
                $data[$field] = $data[$field] ?: 0;
            }
        }

        $setting->fill($data);
        $setting->save();

        return back()->with('success', 'Global Site Settings updated successfully.');
    }
}
