<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

echo "=== UPDATING LOGO ===" . PHP_EOL . PHP_EOL;

// Get all settings
$settings = \App\Models\Setting::all();

echo "Found " . $settings->count() . " setting record(s)" . PHP_EOL . PHP_EOL;

foreach($settings as $setting) {
    echo "Setting ID: " . $setting->id . " (Company: " . ($setting->company_name ?? 'Default') . ")" . PHP_EOL;
    
    echo "  Current logos:" . PHP_EOL;
    echo "    logo_white: " . ($setting->logo_white ?? 'NULL') . PHP_EOL;
    echo "    logo_transparent: " . ($setting->logo_transparent ?? 'NULL') . PHP_EOL;
    echo "    logo_footer: " . ($setting->logo_footer ?? 'NULL') . PHP_EOL;
    
    // Update all logo fields to use the new logo
    $setting->logo_white = 'logo.png';
    $setting->logo_transparent = 'logo.png';
    $setting->logo_footer = 'logo.png';
    $setting->save();
    
    echo "  ✅ Updated to: logo.png" . PHP_EOL . PHP_EOL;
}

echo "✅ All logos updated successfully!" . PHP_EOL;
