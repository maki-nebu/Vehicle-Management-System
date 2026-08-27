<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;

class SettingSeeder extends Seeder
{
    public function run(): void
    {
        Setting::updateOrCreate(
            ['id' => 1],
            [
                'siteTitle'        => 'CarServ',
                'SiteMoto'         => 'Your trusted auto care partner',
                'logo_transparent' => 'logo_transparent.png',
                'logo_white'       => 'logo_white.png',
                'logo_footer'      => 'logo_footer.png',
                'favicon'          => 'favicon.png',
                'keywords'         => 'car, service, auto, repair',
                'sitedescription'  => 'Premium vehicle management system.',
                // counters
                'no_technicians'   => 100,
                'no_clients'       => 50,
                'no_projects'      => 20,
                'no_experience'    => 24,
                'no_social'        => 5,

                // English texts
                'footer_note'      => '© 2025 CarServ. All rights reserved.',
                'contact_note'     => 'Reach us anytime.',
                'about_note'       => 'We have been serving the community for years.',
                'vision'           => 'To be the leading auto‑care platform.',
                'mission'          => 'Deliver reliable, fast, and affordable services.',
                'objectives'       => 'Customer satisfaction, Innovation, Growth.',
                'values'           => 'Integrity, Excellence, Teamwork.',
                'focuses'          => 'Quality, Speed, Transparency.',

                // Amharic (am) placeholders – replace with real translations later
                'footer_note_am'   => '',
                'contact_note_am'  => '',
                'about_note_am'    => '',
                'vision_am'        => '',
                'mission_am'       => '',
                'objectives_am'    => '',
                'values_am'        => '',
                'focuses_am'       => '',

                // Oromo (or) placeholders
                'footer_note_or'   => '',
                'contact_note_or'  => '',
                'about_note_or'    => '',
                'vision_or'        => '',
                'mission_or'       => '',
                'objectives_or'    => '',
                'values_or'        => '',
                'focuses_or'       => '',

                // Contact / social
                'phone'            => '+1234567890',
                'emailNoReply'     => 'noreply@carserv.com',
                'emailInfo'        => 'info@carserv.com',
                'google_map'       => '<iframe src="https://www.google.com/maps/embed?..."></iframe>',
                'about_us'         => 'We are a team of passionate automotive experts.',
                'facebook'         => 'https://facebook.com/carserv',
                'instagram'        => 'https://instagram.com/carserv',
                'youtube'          => 'https://youtube.com/carserv',
                'telegram'         => 'https://t.me/carserv',
                'twitter'          => 'https://twitter.com/carserv',
                'whatsapp'         => '+1234567890',
            ]
        );
    }
}