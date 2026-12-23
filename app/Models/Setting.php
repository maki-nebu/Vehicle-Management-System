<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Setting extends Model
{
    
    use SoftDeletes, HasFactory;

    protected $fillable = [
        'siteTitle', 'SiteMoto', 'logo_transparent', 'logo_white', 'logo_footer',
        'favicon', 'official_stamp', 'keywords', 'sitedescription',
        // counters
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
        'telegram', 'twitter', 'whatsapp','company_name',
        'primary_color', 'secondary_color', 'header_color', 'footer_color', 'font_color',
        'carousel_bg_1', 'carousel_img_1', 'carousel_bg_2', 'carousel_img_2', 'fact_bg_image',
        // new counters
        'no_vehicles', 'no_departments', 'no_driver', 'no_departmenheads', 'no_employees',
    ];
}

    

