<?php

use Illuminate\Support\Facades\Schema;

require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$columns = [
    'siteTitle', 'siteMoto', 'logo_transparent', 'logo_white', 'logo_footer', 'favicon',
    'keywords', 'sitedescription', 'no_technicians', 'no_clients', 'no_projects',
    'no_experience', 'no_social', 'footer_note', 'contact_note', 'about_note',
    'about_image', 'vision', 'mission', 'objectives', 'values', 'focuses',
    'footer_note_am', 'contact_note_am', 'about_note_am', 'vision_am', 'mission_am',
    'objectives_am', 'values_am', 'focuses_am', 'footer_note_or', 'contact_note_or',
    'about_note_or', 'vision_or', 'mission_or', 'objectives_or', 'values_or',
    'focuses_or', 'phone', 'emailNoReply', 'emailInfo', 'google_map', 'about_us',
    'facebook', 'instagram', 'youtube', 'telegram', 'twitter', 'whatsapp'
];

$missing = [];
foreach ($columns as $column) {
    if (!Schema::hasColumn('settings', $column)) {
        $missing[] = $column;
    }
}

echo "Missing columns: " . implode(', ', $missing) . "\n";
