<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

echo "=== UPDATING LOGO ===" . PHP_EOL . PHP_EOL;

// Get the first setting
$setting = \App\Models\Setting::first();

if (!$setting) {
    echo "❌ No settings found in database" . PHP_EOL;
    exit(1);
}

echo "Current logo fields:" . PHP_EOL;
echo "  logo: " . ($setting->logo ?? 'NULL') . PHP_EOL;
echo "  logo_white: " . ($setting->logo_white ?? 'NULL') . PHP_EOL;
echo "  logo_transparent: " . ($setting->logo_transparent ?? 'NULL') . PHP_EOL;
echo "  logo_footer: " . ($setting->logo_footer ?? 'NULL') . PHP_EOL;
echo PHP_EOL;

// Update all logo fields to use the new logo
$setting->logo = 'logo.png';
$setting->logo_white = 'logo.png';
$setting->logo_transparent = 'logo.png';
$setting->logo_footer = 'logo.png';
$setting->save();

echo "✅ Logo updated successfully!" . PHP_EOL;
echo PHP_EOL;

echo "Updated logo fields:" . PHP_EOL;
echo "  logo: " . $setting->logo . PHP_EOL;
echo "  logo_white: " . $setting->logo_white . PHP_EOL;
echo "  logo_transparent: " . $setting->logo_transparent . PHP_EOL;
echo "  logo_footer: " . $setting->logo_footer . PHP_EOL;
