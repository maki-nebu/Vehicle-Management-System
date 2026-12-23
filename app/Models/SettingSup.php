<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class SettingSup extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'siteTitle', 'siteTitle_am', 'SiteMoto', 'siteMoto_am', 'logo_transparent', 'logo_white', 'logo_footer',
        'favicon', 'official_stamp', 'keywords', 'keywords_am', 'sitedescription', 'sitedescription_am',
        // counters
        'no_technicians', 'no_clients', 'no_projects', 'no_experience', 'no_social',
        'no_vehicles', 'no_departments', 'no_driver', 'no_departmenheads', 'no_employees',
        // generic texts
        'footer_note', 'contact_note', 'about_image', 'about_note',
        'vision', 'mission', 'objectives', 'values', 'focuses',
        // Amharic
        'footer_note_am', 'contact_note_am', 'about_note_am',
        'vision_am', 'mission_am', 'objectives_am', 'values_am', 'focuses_am',
        // Oromo
        'footer_note_or', 'contact_note_or', 'about_note_or',
        'vision_or', 'mission_or', 'objectives_or', 'values_or', 'focuses_or',
        // contact / social
        'phone', 'emailNoReply', 'emailInfo', 'google_map',
        'about_us', 'facebook', 'instagram', 'youtube',
        'telegram', 'twitter', 'whatsapp',
        // theme
        'primary_color', 'secondary_color', 'header_color', 'footer_color', 'font_color',
        'carousel_bg_1', 'carousel_img_1', 'carousel_bg_2', 'carousel_img_2', 'fact_bg_image',
        // Home Page Content
        'feature_1_title', 'feature_1_desc', 'feature_1_icon', 'feature_1_title_am', 'feature_1_desc_am',
        'feature_2_title', 'feature_2_desc', 'feature_2_icon', 'feature_2_title_am', 'feature_2_desc_am',
        'feature_3_title', 'feature_3_desc', 'feature_3_icon', 'feature_3_title_am', 'feature_3_desc_am',
        'feature_4_title', 'feature_4_desc', 'feature_4_icon', 'feature_4_title_am', 'feature_4_desc_am',
        'welcome_title', 'welcome_title_am', 'welcome_desc', 'welcome_desc_am',
        // AI Settings
        'ai_enabled', 'ai_fuel_anomaly_threshold', 'ai_health_warning_threshold',
        'ai_health_critical_threshold', 'ai_model_name', 'ai_api_key',
        'ai_ocr_enabled', 'ai_mission_control_enabled'
    ];
}
