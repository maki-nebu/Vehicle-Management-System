<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Setting;
use App\Models\Visibility;

class SettingsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Create default settings if not exists
        if (!Setting::find(1)) {
            Setting::create([
                'id' => 1,
                'siteTitle' => 'Vehicle Management System',
                'SiteMoto' => 'Efficient Fleet Management',
                'keywords' => 'vehicle, management, system, fleet',
                'sitedescription' => 'A comprehensive vehicle management system.',
                'no_technicians' => 0,
                'no_clients' => 0,
                'no_projects' => 0,
                'no_experience' => 0,
                'no_social' => 0,
                'footer_note' => 'All rights reserved.',
                'contact_note' => 'Contact us for more info.',
                'about_note' => 'About our company.',
                'vision' => 'To be the best.',
                'mission' => 'To serve our clients.',
                'objectives' => 'Efficiency and reliability.',
                'values' => 'Integrity, Innovation.',
                'focuses' => 'Customer satisfaction.',
                'phone' => '+1234567890',
                'emailNoReply' => 'noreply@example.com',
                'emailInfo' => 'info@example.com',
                'google_map' => '',
                'facebook' => '#',
                'instagram' => '#',
                'youtube' => '#',
                'telegram' => '#',
                'twitter' => '#',
                'whatsapp' => '#',
                'company_name' => 'My Company',
            ]);
        }

        // Create default visibility if not exists
        if (!Visibility::find(1)) {
            Visibility::create([
                'id' => 1,
                'home_counters' => 1,
                'home_departments' => 1,
                'home_directorates' => 1,
                'home_events' => 1,
                'home_services' => 1,
                'home_head' => 1,
                'home_testimony' => 1,
                'home_news' => 1,
                'home_popup' => 1,
                'home_gallery' => 1,
                'home_mission' => 1,
                'home_app' => 1,
                'home_address' => 1,
            ]);
        }
    }
}
