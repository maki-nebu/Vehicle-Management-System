<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

echo "=== TESTING AMHARIC FIELDS SAVE ===" . PHP_EOL . PHP_EOL;

// Get the super admin setting
$setting = \App\Models\SettingSup::first();

if (!$setting) {
    echo "❌ No SettingSup record found" . PHP_EOL;
    exit(1);
}

echo "Current values:" . PHP_EOL;
echo "  siteTitle: " . ($setting->siteTitle ?? 'NULL') . PHP_EOL;
echo "  siteTitle_am: " . ($setting->siteTitle_am ?? 'NULL') . PHP_EOL;
echo "  SiteMoto: " . ($setting->SiteMoto ?? 'NULL') . PHP_EOL;
echo "  SiteMoto_am: " . ($setting->SiteMoto_am ?? 'NULL') . PHP_EOL;
echo "  keywords_am: " . ($setting->keywords_am ?? 'NULL') . PHP_EOL;
echo "  sitedescription_am: " . ($setting->sitedescription_am ?? 'NULL') . PHP_EOL;
echo PHP_EOL;

// Test saving Amharic data
echo "Testing save..." . PHP_EOL;
try {
    $setting->siteTitle_am = 'የተሽከርካሪ አስተዳደር ስርዓት';
    $setting->SiteMoto_am = 'ውጤታማ የአጓጓዥ አስተዳደር';
    $setting->keywords_am = 'መኪና, አስተዳደር, ስርዓት';
    $setting->sitedescription_am = 'የተሽከርካሪ አስተዳደር ስርዓት ለድርጅቶች';
    $setting->save();
    
    echo "✅ Save successful!" . PHP_EOL . PHP_EOL;
    
    // Reload from database
    $setting->refresh();
    
    echo "Values after save:" . PHP_EOL;
    echo "  siteTitle_am: " . ($setting->siteTitle_am ?? 'NULL') . PHP_EOL;
    echo "  SiteMoto_am: " . ($setting->SiteMoto_am ?? 'NULL') . PHP_EOL;
    echo "  keywords_am: " . ($setting->keywords_am ?? 'NULL') . PHP_EOL;
    echo "  sitedescription_am: " . ($setting->sitedescription_am ?? 'NULL') . PHP_EOL;
    
} catch (Exception $e) {
    echo "❌ Error: " . $e->getMessage() . PHP_EOL;
}
