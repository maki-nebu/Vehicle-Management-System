<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SettingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run()
    {
        $settings = [
            [
                'siteTitle' => 'My Website',
                'siteMoto' => 'Welcome to My Website',
                'logo_transparent' => 'transparent_logo.png',
                'logo_white' => 'white_logo.png',
                'logo_footer' => 'footer_logo.png',
                'favicon' => 'favicon.ico',
                'keywords' => 'website, example, Laravel',
                'sitedescription' => 'This is a sample website built with Laravel.',
                'no_livers' => '100',
                'no_projects' => '50',
                'no_services' => '20',
                'no_hours' => '24',
                'no_social' => '5',

                'footer_note' => 'Copyright © 2023 My Website. All Rights Reserved.',
                'contact_note' => 'Feel free to contact us for any inquiries.',
                'about_note' => 'We are a leading company in the industry.',
                'about_image' => 'about_image.jpg',
                'vision' => 'To be a global leader in our field.',
                'mission' => 'Providing high-quality services to our clients.',
                'objectives' => 'Delivering innovative solutions and exceeding expectations.',
                'values' => 'Integrity, Excellence, Collaboration.',
                'focuses' => 'Customer satisfaction, Innovation.',

                'footer_note_am' => 'Delivering innovative solutions and exceeding expectations',
                'contact_note_am' => 'Delivering innovative solutions and exceeding expectations',
                'about_note_am' => 'Delivering innovative solutions and exceeding expectations',
                'vision_am' => 'Delivering innovative solutions and exceeding expectations',
                'mission_am' => 'Delivering innovative solutions and exceeding expectations',
                'objectives_am' => 'Delivering innovative solutions and exceeding expectations',
                'values_am' => 'Delivering innovative solutions and exceeding expectations',
                'focuses_am' => 'Delivering innovative solutions and exceeding expectations',
                'footer_note_or' => 'Delivering innovative solutions and exceeding expectations',
                'contact_note_or' => 'Delivering innovative solutions and exceeding expectations',
                'about_note_or' => 'Delivering innovative solutions and exceeding expectations',
                'vision_or' => 'Delivering innovative solutions and exceeding expectations',
                'mission_or' => 'Delivering innovative solutions and exceeding expectations',
                'objectives_or' => 'Delivering innovative solutions and exceeding expectations',
                'values_or' => 'Delivering innovative solutions and exceeding expectations',
                'focuses_or' => 'Delivering innovative solutions and exceeding expectations',
                'phone' => '+1234567890',
                'emailNoReply' => 'noreply@example.com',
                'emailInfo' => 'info@example.com',
                'google_map' => 'https://maps.google.com/example',
                'about_us' => 'About us content goes here.',
                'facebook' => 'https://www.facebook.com/example',
                'instagram' => 'https://www.instagram.com/example',
                'youtube' => 'https://www.youtube.com/example',
                'telegram' => 'https://t.me/example',
                'twitter' => 'https://twitter.com/example',
                'whatsapp' => '+1234567890',
            ],
            // Add more dummy data arrays here
        ];

        foreach ($settings as $setting) {
            Setting::create($setting);
        }
    }
}
