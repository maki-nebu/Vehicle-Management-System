<?php

namespace App\Http\Controllers\Super;

use App\Http\Controllers\Controller;
use App\Models\SettingSup;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;

class SettingController extends Controller
{
    /**
     * Safely count records in a table (returns 0 if table doesn't exist)
     */
    private function safeCount($table)
    {
        try {
            return DB::table($table)->count();
        } catch (\Exception $e) {
            return 0;
        }
    }

    /**
     * Safely count records with a WHERE condition (returns 0 if table doesn't exist)
     */
    private function safeCountWhere($table, $column, $value)
    {
        try {
            return DB::table($table)->where($column, $value)->count();
        } catch (\Exception $e) {
            return 0;
        }
    }

    public function index()
    {
        // Fetch or create the single record for Super Admin settings
        $setting = SettingSup::firstOrCreate([], [
            'siteTitle' => 'Vehicle Management System', 
            'SiteMoto' => 'Regional Fleet Management'
        ]);
        
        // Get real counts from database (with error handling for missing tables)
        $realCounts = [
            'vehicles' => $this->safeCount('vehicles'),
            'drivers' => $this->safeCount('drivers'),
            'departments' => $this->safeCount('departments'),
            'employees' => $this->safeCount('employees'),
            'clients' => $this->safeCount('admins'), // Admin users count
            'projects' => 0, // Trips table doesn't exist yet
        ];
        
        return view('super_admin.settings.index', compact('setting', 'realCounts'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'siteTitle' => 'nullable|string',
            'siteTitle_am' => 'nullable|string',
            'SiteMoto' => 'nullable|string',
            'siteMoto_am' => 'nullable|string',
            'keywords_am' => 'nullable|string',
            'sitedescription_am' => 'nullable|string',
            'welcome_title_am' => 'nullable|string',
            'welcome_desc_am' => 'nullable|string',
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
            // Image validations
            'logo_transparent' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'logo_white' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'logo_footer' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'favicon' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg,ico|max:1024',
            'official_stamp' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'about_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'fact_bg_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:5120',
            'carousel_bg_1' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:5120',
            'carousel_img_1' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:5120',
            'carousel_bg_2' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:5120',
            'carousel_img_2' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:5120',
        ]);

        $setting = SettingSup::first();
        if (!$setting) {
            $setting = new SettingSup();
        }

        // Handle image uploads
        $slug = $request->siteTitle ? Str::slug($request->siteTitle) : 'global-site';
        $now  = Carbon::now()->toDateString();
        
        $imageFields = [
            'logo_transparent', 'logo_white', 'logo_footer', 'favicon', 'official_stamp', 
            'about_image', 'fact_bg_image', 
            'carousel_bg_1', 'carousel_img_1', 
            'carousel_bg_2', 'carousel_img_2',
            'feature_1_icon', 'feature_2_icon', 'feature_3_icon'
        ];
        
        $uploadedFiles = [];
        $uploadErrors = [];
        $debugInfo = [];
        
        foreach ($imageFields as $field) {
            if ($request->hasFile($field)) {
                try {
                    $file = $request->file($field);
                    
                    // Debug info
                    $debugInfo[$field] = [
                        'original_name' => $file->getClientOriginalName(),
                        'size' => $file->getSize(),
                        'mime' => $file->getMimeType(),
                        'error' => $file->getError(),
                        'is_valid' => $file->isValid()
                    ];
                    
                    // Check if file is valid
                    if (!$file->isValid()) {
                        $uploadErrors[] = "{$field}: Invalid file - Error code: " . $file->getError() . " - " . $file->getErrorMessage();
                        continue;
                    }

                    $name = $slug . '-' . $now . '-' . uniqid() . '.' . $file->getClientOriginalExtension();
                    $uploadPath = public_path('uploads/Setting');

                    // Create directory if it doesn't exist
                    if (!file_exists($uploadPath)) {
                        if (!mkdir($uploadPath, 0777, true)) {
                            $uploadErrors[] = "{$field}: Failed to create directory {$uploadPath}";
                            continue;
                        }
                    }

                    // Check if directory is writable
                    if (!is_writable($uploadPath)) {
                        $uploadErrors[] = "{$field}: Directory not writable: {$uploadPath}";
                        continue;
                    }

                    // Get full destination path
                    $fullPath = $uploadPath . DIRECTORY_SEPARATOR . $name;
                    
                    // Try to move the file
                    try {
                        $moved = $file->move($uploadPath, $name);
                        
                        if (!$moved) {
                            $uploadErrors[] = "{$field}: move() returned false";
                            continue;
                        }
                    } catch (\Exception $moveEx) {
                        $uploadErrors[] = "{$field}: Exception during move - " . $moveEx->getMessage();
                        continue;
                    }

                    // CRITICAL: Verify file exists after upload
                    if (file_exists($fullPath)) {
                        // File successfully saved - now update database field
                        $setting->$field = $name;
                        $uploadedFiles[] = $field;
                    } else {
                        $uploadErrors[] = "{$field}: File move reported success but file does not exist at: {$fullPath}";
                    }
                } catch (\Exception $e) {
                    $uploadErrors[] = "{$field}: Exception - " . $e->getMessage();
                }
            }
        }
        
        // If there are upload errors, show them with debug info
        if (!empty($uploadErrors)) {
            $errorMsg = 'Upload errors: ' . implode(' | ', $uploadErrors);
            if (!empty($debugInfo)) {
                $errorMsg .= ' | Debug: ' . json_encode($debugInfo);
            }
            return back()->with('error', $errorMsg)->withInput();
        }

        // Get all relevant fields
        $data = $request->only([
            'siteTitle', 'siteTitle_am', 'SiteMoto', 'siteMoto_am', 'sitedescription', 'sitedescription_am', 'keywords', 'keywords_am', 'google_map',
            'phone', 'emailInfo', 'about_note', 'footer_note',
            'vision', 'mission', 'objectives', 'values', 'focuses',
            'about_note_am', 'footer_note_am', 'vision_am', 'mission_am', 'objectives_am', 'values_am', 'focuses_am',
            'about_note_or', 'footer_note_or', 'vision_or', 'mission_or', 'objectives_or', 'values_or', 'focuses_or',
            'no_technicians', 'no_clients', 'no_projects', 'no_experience', 'no_social', 'no_vehicles', 'no_departments', 'no_driver', 'no_departmenheads', 'no_employees',
            'primary_color', 'secondary_color', 'header_color', 'footer_color', 'font_color',
            'feature_1_title', 'feature_1_desc', 'feature_1_title_am', 'feature_1_desc_am',
            'feature_2_title', 'feature_2_desc', 'feature_2_title_am', 'feature_2_desc_am',
            'feature_3_title', 'feature_3_desc', 'feature_3_title_am', 'feature_3_desc_am',
            'feature_4_title', 'feature_4_desc', 'feature_4_title_am', 'feature_4_desc_am',
            'welcome_title', 'welcome_title_am', 'welcome_desc', 'welcome_desc_am',
            'ai_enabled', 'ai_fuel_anomaly_threshold', 'ai_health_warning_threshold',
            'ai_health_critical_threshold', 'ai_model_name', 'ai_api_key',
            'ai_ocr_enabled', 'ai_mission_control_enabled'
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

        // Only save to database if we have something to save (text fields or successful uploads)
        $hasChanges = false;
        
        // Check if any non-image fields changed
        foreach ($data as $key => $value) {
            if ($setting->$key != $value) {
                $hasChanges = true;
                break;
            }
        }
        
        // Or if we have successful uploads
        if (!empty($uploadedFiles)) {
            $hasChanges = true;
        }
        
        if ($hasChanges) {
            $setting->fill($data);
            $setting->save();
        }

        $successMsg = 'Global Site Settings updated successfully.';
        if (!empty($uploadedFiles)) {
            $successMsg .= ' Images uploaded: ' . implode(', ', $uploadedFiles) . '.';
        }
        if (!$hasChanges) {
            $successMsg = 'No changes detected.';
        }

        return back()->with('success', $successMsg);
    }

    /**
     * Show upload diagnostic test page
     */
    public function testUploadPage()
    {
        return view('super_admin.test-upload');
    }

    /**
     * Process test upload to diagnose issues
     */
    public function testUploadProcess(Request $request)
    {
        $result = [
            'timestamp' => now()->toDateTimeString(),
            'test_status' => 'STARTED'
        ];

        try {
            // Check if file was uploaded
            if (!$request->hasFile('test_file')) {
                $result['test_status'] = 'FAILED';
                $result['error'] = 'No file was uploaded';
                $result['request_files'] = $_FILES;
                return back()->with('result', $result);
            }

            $file = $request->file('test_file');
            
            // Get file info
            $result['file_info'] = [
                'original_name' => $file->getClientOriginalName(),
                'size' => $file->getSize(),
                'mime_type' => $file->getMimeType(),
                'extension' => $file->getClientOriginalExtension(),
                'is_valid' => $file->isValid(),
                'error_code' => $file->getError(),
                'error_message' => $file->getErrorMessage()
            ];

            if (!$file->isValid()) {
                $result['test_status'] = 'FAILED';
                $result['error'] = 'File validation failed';
                return back()->with('result', $result);
            }

            // Test 1: Laravel Storage Method (used for profile photos)
            try {
                $storagePath = $file->store('test_uploads', 'public');
                $result['storage_test'] = [
                    'status' => 'SUCCESS',
                    'path' => $storagePath,
                    'full_path' => storage_path('app/public/' . $storagePath),
                    'file_exists' => Storage::disk('public')->exists($storagePath),
                    'file_size' => Storage::disk('public')->exists($storagePath) ? Storage::disk('public')->size($storagePath) : 0
                ];
                
                // Clean up test file
                if (Storage::disk('public')->exists($storagePath)) {
                    Storage::disk('public')->delete($storagePath);
                }
            } catch (\Exception $e) {
                $result['storage_test'] = [
                    'status' => 'FAILED',
                    'error' => $e->getMessage()
                ];
            }

            // Test 2: Direct Move Method (used for settings images)
            try {
                $uploadPath = public_path('uploads/test');
                if (!file_exists($uploadPath)) {
                    mkdir($uploadPath, 0777, true);
                }

                $testName = 'test-' . time() . '.' . $file->getClientOriginalExtension();
                $moved = $request->file('test_file')->move($uploadPath, $testName);
                $fullPath = $uploadPath . DIRECTORY_SEPARATOR . $testName;
                
                $result['direct_move_test'] = [
                    'status' => 'SUCCESS',
                    'path' => 'uploads/test/' . $testName,
                    'full_path' => $fullPath,
                    'file_exists' => file_exists($fullPath),
                    'file_size' => file_exists($fullPath) ? filesize($fullPath) : 0,
                    'is_readable' => file_exists($fullPath) ? is_readable($fullPath) : false
                ];
                
                // Clean up test file
                if (file_exists($fullPath)) {
                    unlink($fullPath);
                }
                if (is_dir($uploadPath) && count(scandir($uploadPath)) == 2) {
                    rmdir($uploadPath);
                }
            } catch (\Exception $e) {
                $result['direct_move_test'] = [
                    'status' => 'FAILED',
                    'error' => $e->getMessage()
                ];
            }

            $result['test_status'] = 'COMPLETED';
            
        } catch (\Exception $e) {
            $result['test_status'] = 'EXCEPTION';
            $result['exception'] = $e->getMessage();
            $result['trace'] = $e->getTraceAsString();
        }

        return back()->with('result', $result);
    }
}
