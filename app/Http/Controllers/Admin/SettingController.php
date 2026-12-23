<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use App\Models\Visibility;
use App\Models\HeadMessage;
use App\Models\Log;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Carbon\Carbon;

class SettingController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:admin,vehicle_manager');
        // Ensure only allowed users with permission can access
        $this->middleware(function ($request, $next) {
            if (auth()->guard('vehicle_manager')->check()) {
                return $next($request);
            }
            // For admin, check typical permission
            if (auth()->guard('admin')->user() && auth()->guard('admin')->user()->can('manage_settings', 'admin')) {
                return $next($request);
            }
            
            abort(403, 'Unauthorized action.');
        });
    }

    // ---------------------------------------------------------------
    // Settings Index - List all setting categories
    // ---------------------------------------------------------------
    public function index()
    {
        return view('admin.setting.index');
    }

    private function getSetting()
    {
        $user = auth()->user();
        
        // Determine company name based on authentication context
        // Super Admins manage Global Settings (company_name = null)
        // Admins manage Company Settings (company_name = $user->company_name)
        
        $companyName = null;

        if (auth()->guard('admin')->check()) {
            // Company Admin
            $companyName = $user->company_name; 
        } elseif (auth()->guard('vehicle_manager')->check()) {
            // Vehicle Manager
            $companyName = $user->company_name;
        } elseif (auth()->guard('super_admin')->check() || (isset($user->role) && $user->role === 'super_admin')) {
             // Super Admins might edit global settings OR potentially specific company settings if impersonating
             // For now, assume Super Admin edits Global Settings unless context implies otherwise
             $companyName = null; 
        }

        // Find existing setting or create new
        if ($companyName) {
            $setting = Setting::where('company_name', $companyName)->first();
        } else {
            $setting = Setting::whereNull('company_name')->first();
        }

        if (!$setting) {
            $setting = Setting::create([
                'company_name' => $companyName,
                'siteTitle' => $companyName ?? 'Vehicle Management System',
                'SiteMoto'  => 'Vehicle Management Portal',
                'keywords'  => 'vehicle, management, system',
                'sitedescription' => 'Advanced Vehicle Management System',
                // Initialize counters
                'no_vehicles' => 0, 'no_departments' => 0, 'no_driver' => 0, 'no_departmenheads' => 0, 'no_employees' => 0,
                // Initialize text fields to empty strings
                'footer_note' => '', 'contact_note' => '', 'about_note' => '',
                'vision' => '', 'mission' => '', 'objectives' => '', 'values' => '', 'focuses' => '',
                'footer_note_am' => '', 'contact_note_am' => '', 'about_note_am' => '',
                'vision_am' => '', 'mission_am' => '', 'objectives_am' => '', 'values_am' => '', 'focuses_am' => '',
                'footer_note_or' => '', 'contact_note_or' => '', 'about_note_or' => '',
                'vision_or' => '', 'mission_or' => '', 'objectives_or' => '', 'values_or' => '', 'focuses_or' => '',
                'phone' => '', 'emailNoReply' => '', 'emailInfo' => '', 'google_map' => '',
                'about_us' => '', 'facebook' => '', 'instagram' => '', 'youtube' => '',
                'telegram' => '', 'twitter' => '', 'whatsapp' => '',
            ]);
        }

        return $setting;
    }

    // ---------------------------------------------------------------
    // Show General Settings Page
    // ---------------------------------------------------------------
    public function showGeneral()
    {
        $setting = $this->getSetting();
        return view('admin.setting.general', compact('setting'));
    }

    // ---------------------------------------------------------------
    // Show English Settings Page
    // ---------------------------------------------------------------
    public function showEnglish()
    {
        $setting = $this->getSetting();
        return view('admin.setting.english', compact('setting'));
    }

    // ---------------------------------------------------------------
    // Show Amharic Settings Page
    // ---------------------------------------------------------------
    public function showAmharic()
    {
        $setting = $this->getSetting();
        return view('admin.setting.amharic', compact('setting'));
    }

    // ---------------------------------------------------------------
    // Show Contact Settings Page
    // ---------------------------------------------------------------
    public function showContact()
    {
        $setting = $this->getSetting();
        return view('admin.setting.contact', compact('setting'));
    }

    // ---------------------------------------------------------------
    // Show Home Visibility Page
    // ---------------------------------------------------------------
    public function showHome()
    {
        $setting = $this->getSetting();
        $visible = Visibility::find(1);
        return view('admin.setting.home', compact('setting', 'visible'));
    }

    // ---------------------------------------------------------------
    // OLD: Show settings page (kept for backward compatibility)
    // ---------------------------------------------------------------
    public function site()
    {
        $setting = $this->getSetting();
        $visible = Visibility::find(1);

        return view('admin.setting.index_old', compact('setting', 'visible'));
    }

    // ---------------------------------------------------------------
    // General settings (site title, moto, counters, logos, company)
    // ---------------------------------------------------------------
    public function general(Request $request)
    {
        $this->validate($request, [
            'siteTitle'        => 'nullable|string|max:255',
            'SiteMoto'         => 'nullable|string|max:255',
            'keywords'         => 'nullable|string',
            'sitedescription'  => 'nullable|string',
            'logo_transparent' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'logo_white'       => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'logo_footer'      => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'favicon'          => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:1024',
            'official_stamp'   => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'about_image'      => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'carousel_bg_1'    => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:5120',
            'carousel_img_1'   => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:5120',
            'carousel_bg_2'    => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:5120',
            'carousel_img_2'   => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:5120',
            'fact_bg_image'    => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        $setting = $this->getSetting();

        // Handle image uploads
        $slug = Str::slug($request->siteTitle);
        if (empty($slug)) {
            $slug = Str::slug($setting->company_name ?? 'brand');
        }
        $now  = Carbon::now()->toDateString();

        foreach ([
            'logo_transparent', 'logo_white', 'logo_footer', 'favicon', 'official_stamp', 
            'about_image', 'carousel_bg_1', 'carousel_img_1', 
            'carousel_bg_2', 'carousel_img_2', 'fact_bg_image'
        ] as $field) {
            if ($request->hasFile($field)) {
                try {
                    $file = $request->file($field);

                    // Validate file
                    if (!$file->isValid()) {
                        return back()->with('error', "Invalid file upload for {$field}");
                    }

                    $name = $slug . '-' . $now . '-' . uniqid() . '.' . $file->getClientOriginalExtension();

                    $uploadPath = public_path('uploads/Setting');
                    if (!file_exists($uploadPath)) {
                        mkdir($uploadPath, 0777, true);
                    }

                    // Check if folder is writable
                    if (!is_writable($uploadPath)) {
                        return back()->with('error', "Upload folder is not writable: {$uploadPath}");
                    }

                    $file->move($uploadPath, $name);

                    // Verify file was actually saved
                    if (file_exists($uploadPath . '/' . $name)) {
                        $setting->$field = $name;
                    } else {
                        return back()->with('error', "File upload failed for {$field}");
                    }
                } catch (\Exception $e) {
                    return back()->with('error', "Upload error for {$field}: " . $e->getMessage());
                }
            }
        }

        // Save text data
        $setting->siteTitle       = $request->siteTitle;
        $setting->SiteMoto        = $request->SiteMoto;
        $setting->keywords        = $request->keywords;
        $setting->sitedescription = $request->sitedescription;

        // Save Counters
        $setting->no_departments    = $request->no_departments ?? 0;
        $setting->no_employees      = $request->no_employees ?? 0;
        $setting->no_driver         = $request->no_driver ?? 0;
        $setting->no_vehicles       = $request->no_vehicles ?? 0;
        $setting->no_departmenheads = $request->no_departmenheads ?? 0;

        // Colors
        $setting->primary_color   = $request->primary_color;
        $setting->secondary_color = $request->secondary_color;
        $setting->header_color    = $request->header_color;
        $setting->footer_color    = $request->footer_color;
        $setting->font_color      = $request->font_color;
        
        $setting->save();

        Log::create([
            'action'  => 'General site settings updated',
            'user_id' => Auth::id(),
        ]);

        return back()->with('successMsg', 'General Settings Successfully Updated!');
    }

    // ---------------------------------------------------------------
    // English text settings
    // ---------------------------------------------------------------
    public function setEn(Request $request)
    {
        $this->validate($request, [
            'footer_note'  => 'nullable|string',
            'contact_note' => 'nullable|string',
            'about_note'   => 'nullable|string',
            'vision'       => 'nullable|string',
            'mission'      => 'nullable|string',
            'objectives'   => 'nullable|string',
            'values'       => 'nullable|string',
            'focuses'      => 'nullable|string',
        ]);

        $setting = $this->getSetting();

        $setting->footer_note  = $request->footer_note;
        $setting->contact_note = $request->contact_note;
        $setting->about_note   = $request->about_note;
        $setting->vision       = $request->vision;
        $setting->mission      = $request->mission;
        $setting->objectives   = $request->objectives;
        $setting->values       = $request->values;
        $setting->focuses      = $request->focuses;

        $setting->save();

        Log::create([
            'action'  => 'English Settings updated',
            'user_id' => Auth::id(),
        ]);

        return back()->with('successMsg', 'English Settings Updated!');
    }

    // ---------------------------------------------------------------
    // Amharic settings
    // ---------------------------------------------------------------
    public function setAm(Request $request)
    {
        $this->validate($request, [
            'footer_note_am'  => 'nullable|string',
            'contact_note_am' => 'nullable|string',
            'about_note_am'   => 'nullable|string',
            'vision_am'       => 'nullable|string',
            'mission_am'      => 'nullable|string',
            'objectives_am'   => 'nullable|string',
            'values_am'       => 'nullable|string',
            'focuses_am'      => 'nullable|string',
        ]);

        $setting = $this->getSetting();

        $setting->footer_note_am  = $request->footer_note_am;
        $setting->contact_note_am = $request->contact_note_am;
        $setting->about_note_am   = $request->about_note_am;
        $setting->vision_am       = $request->vision_am;
        $setting->mission_am      = $request->mission_am;
        $setting->objectives_am   = $request->objectives_am;
        $setting->values_am       = $request->values_am;
        $setting->focuses_am      = $request->focuses_am;

        $setting->save();

        Log::create([
            'action' => 'Amharic Settings updated',
            'user_id' => Auth::id(),
        ]);

        return back()->with('successMsg', 'Amharic Settings Updated!');
    }

    // ---------------------------------------------------------------
    // Oromo settings
    // ---------------------------------------------------------------
    public function setOr(Request $request)
    {
        $this->validate($request, [
            'footer_note_or'  => 'nullable|string',
            'contact_note_or' => 'nullable|string',
            'about_note_or'   => 'nullable|string',
            'vision_or'       => 'nullable|string',
            'mission_or'      => 'nullable|string',
            'objectives_or'   => 'nullable|string',
            'values_or'       => 'nullable|string',
            'focuses_or'      => 'nullable|string',
        ]);

        $setting = $this->getSetting();

        $setting->footer_note_or  = $request->footer_note_or;
        $setting->contact_note_or = $request->contact_note_or;
        $setting->about_note_or   = $request->about_note_or;
        $setting->vision_or       = $request->vision_or;
        $setting->mission_or      = $request->mission_or;
        $setting->objectives_or   = $request->objectives_or;
        $setting->values_or       = $request->values_or;
        $setting->focuses_or      = $request->focuses_or;

        $setting->save();

        Log::create([
            'action' => 'Oromo Settings updated',
            'user_id' => Auth::id(),
        ]);

        return back()->with('successMsg', 'Oromo Settings Updated!');
    }

    // ---------------------------------------------------------------
    // Contact & Social Links
    // ---------------------------------------------------------------
    public function contact(Request $request)
    {
        $this->validate($request, [
            'phone'        => 'nullable|string',
            'emailInfo'    => 'nullable|email',
            'google_map'   => 'nullable|string',
            'facebook'     => 'nullable|string',
            'instagram'    => 'nullable|string',
            'youtube'      => 'nullable|string',
            'telegram'     => 'nullable|string',
            'twitter'      => 'nullable|string',
            'whatsapp'     => 'nullable|string',
        ]);

        $setting = $this->getSetting();

        $setting->phone        = $request->phone;
        $setting->emailInfo    = $request->emailInfo;
        $setting->google_map   = $request->google_map;
        $setting->facebook     = $request->facebook;
        $setting->instagram    = $request->instagram;
        $setting->youtube      = $request->youtube;
        $setting->telegram     = $request->telegram;
        $setting->twitter      = $request->twitter;
        $setting->whatsapp     = $request->whatsapp;

        $setting->save();

        Log::create([
            'action'  => 'Contact settings updated',
            'user_id' => Auth::id(),
        ]);

        return back()->with('successMsg', 'Contact Settings Updated!');
    }

    // ---------------------------------------------------------------
    // Homepage visibility options
    // ---------------------------------------------------------------
    public function homesetting(Request $request)
    {
        $visible = Visibility::find(1);

        foreach ([
            'home_counters', 'home_departments', 'home_directorates',
            'home_events', 'home_services', 'home_head', 'home_testimony',
            'home_news', 'home_popup', 'home_gallery', 'home_mission',
            'home_app', 'home_address'
        ] as $field) {
            $visible->$field = $request->has($field) ? 1 : 0;
        }

        $visible->save();

        Log::create([
            'action' => 'Homepage visibility updated',
            'user_id' => Auth::id(),
        ]);

        return back()->with('successMsg', 'Visibility Updated!');
    }

    // ---------------------------------------------------------------
    // Head message
    // ---------------------------------------------------------------
    public function setHeadMessage(Request $request)
    {
        $this->validate($request, [
            'full_name'    => 'nullable|string',
            'full_name_am' => 'nullable|string',
            'full_name_or' => 'nullable|string',
            'message'      => 'nullable|string',
            'message_am'   => 'nullable|string',
            'message_or'   => 'nullable|string',
            'intro'        => 'nullable|string',
            'intro_am'     => 'nullable|string',
            'intro_or'     => 'nullable|string',
            'photo'        => 'nullable|mimes:jpeg,jpg,png,svg',
        ]);

        $head = HeadMessage::find(1);

        $head->full_name    = $request->full_name;
        $head->full_name_am = $request->full_name_am;
        $head->full_name_or = $request->full_name_or;
        $head->message      = $request->message;
        $head->message_am   = $request->message_am;
        $head->message_or   = $request->message_or;
        $head->intro        = $request->intro;
        $head->intro_am     = $request->intro_am;
        $head->intro_or     = $request->intro_or;

        if ($request->hasFile('photo')) {

            $slug = Str::slug($request->full_name);
            $file = $request->file('photo');

            $name = $slug . '-' . Carbon::now()->toDateString() . '-' . uniqid() . '.' . $file->getClientOriginalExtension();

            if (!file_exists('uploads/Head')) {
                mkdir('uploads/Head', 0777, true);
            }

            $file->move('uploads/Head', $name);

            $head->photo = $name;
        }

        $head->save();

        Log::create([
            'action' => 'Head Message updated',
            'user_id' => Auth::id(),
        ]);

        return back()->with('successMsg', 'Head Message Updated!');
    }

    public function password()
    {
        $user = auth()->user();
        return view('admin.setting.password', compact('user'));
    }

    public function changepassword(Request $request)
    {
        try {
            $user = auth()->user();

            if (!Hash::check($request->input('current-password'), $user->password)) {
                return redirect()->back()->with('errorMsg', 'Current password does not match.');
            }

            if ($request->input('current-password') === $request->input('new-password')) {
                return redirect()->back()->with('errorMsg', 'New Password cannot be the same as current password.');
            }

            $request->validate([
                'current-password' => 'required',
                'new-password' => 'required|string|min:6|confirmed',
            ]);

            $user->password = Hash::make($request->input('new-password'));
            $user->save();

            return redirect()->back()->with('successMsg', 'Password Changed!');
        } catch (\Throwable $th) {
            return redirect()->back()->with('infoMsg', $th->getMessage());
        }
    }
}
