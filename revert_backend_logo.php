<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

echo "=== REVERTING BACKEND LOGO CHANGES ===" . PHP_EOL . PHP_EOL;

// Revert each company's logo to original
$settings = [
    1 => ['white' => null, 'transparent' => null, 'footer' => null],
    2 => [
        'white' => 'innovation-technology-2025-12-27-69505c6472bf0.png',
        'transparent' => 'innovation-technology-2026-02-13-698edc38847e9.png',
        'footer' => 'innovation-technology-2025-12-27-69505c6473821.png'
    ],
    3 => ['white' => null, 'transparent' => null, 'footer' => 'itdse-2025-12-28-6951c0fd0b4d5.jpg'],
    4 => ['white' => null, 'transparent' => null, 'footer' => null],
];

foreach($settings as $id => $logos) {
    $setting = \App\Models\Setting::find($id);
    if ($setting) {
        $setting->logo_white = $logos['white'];
        $setting->logo_transparent = $logos['transparent'];
        $setting->logo_footer = $logos['footer'];
        $setting->save();
        
        echo "✅ Reverted Setting ID $id (Company: " . $setting->company_name . ")" . PHP_EOL;
    }
}

echo PHP_EOL . "✅ Backend logos reverted to original!" . PHP_EOL;
echo "Mobile app logo remains updated." . PHP_EOL;
