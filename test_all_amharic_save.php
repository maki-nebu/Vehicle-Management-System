<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

echo "=== TESTING ALL AMHARIC FIELDS SAVE ===" . PHP_EOL . PHP_EOL;

$setting = \App\Models\SettingSup::first();

if (!$setting) {
    echo "❌ No setting found" . PHP_EOL;
    exit(1);
}

echo "Current fillable fields in model:" . PHP_EOL;
$fillable = $setting->getFillable();
$amharicFields = array_filter($fillable, function($field) {
    return strpos($field, '_am') !== false;
});
foreach($amharicFields as $field) {
    echo "  - " . $field . PHP_EOL;
}

echo PHP_EOL . "Testing save for all Amharic fields:" . PHP_EOL . PHP_EOL;

// Test data
$testData = [
    'siteTitle_am' => 'የተሽከርካሪ አስተዳደር ስርዓት TEST',
    'siteMoto_am' => 'ውጤታማ የአጓጓዥ አስተዳደር TEST',
    'keywords_am' => 'መኪና, አስተዳደር, ስርዓት TEST',
    'sitedescription_am' => 'የተሽከርካሪ አስተዳደር ስርዓት ለድርጅቶች TEST',
    'welcome_title_am' => 'እንኳን ወደ VMS በደህና መጡ TEST',
    'welcome_desc_am' => 'ሁሉን አቀፍ የተሽከርካሪ አስተዳደር TEST'
];

foreach($testData as $field => $value) {
    echo "Testing field: $field" . PHP_EOL;
    
    // Check if column exists in database
    $columns = DB::select("SHOW COLUMNS FROM setting_sups WHERE Field = '$field'");
    if (empty($columns)) {
        echo "  ❌ Column does NOT exist in database!" . PHP_EOL;
        continue;
    } else {
        echo "  ✅ Column exists in database" . PHP_EOL;
    }
    
    // Check if field is fillable
    if (in_array($field, $fillable)) {
        echo "  ✅ Field is in fillable array" . PHP_EOL;
    } else {
        echo "  ❌ Field is NOT in fillable array!" . PHP_EOL;
        continue;
    }
    
    // Try to save
    $setting->$field = $value;
    $result = $setting->save();
    echo "  Save result: " . ($result ? "✅ TRUE" : "❌ FALSE") . PHP_EOL;
    
    // Reload and verify
    $setting->refresh();
    $savedValue = $setting->$field;
    if ($savedValue == $value) {
        echo "  ✅ VERIFIED: Data saved correctly!" . PHP_EOL;
    } else {
        echo "  ❌ FAILED: Expected '$value', got '" . ($savedValue ?? 'NULL') . "'" . PHP_EOL;
    }
    
    echo PHP_EOL;
}

echo "=== FINAL CHECK ===" . PHP_EOL;
$setting->refresh();
echo "siteTitle_am: " . ($setting->siteTitle_am ?? 'NULL') . PHP_EOL;
echo "siteMoto_am: " . ($setting->siteMoto_am ?? 'NULL') . PHP_EOL;
echo "keywords_am: " . ($setting->keywords_am ?? 'NULL') . PHP_EOL;
echo "sitedescription_am: " . ($setting->sitedescription_am ?? 'NULL') . PHP_EOL;
echo "welcome_title_am: " . ($setting->welcome_title_am ?? 'NULL') . PHP_EOL;
echo "welcome_desc_am: " . ($setting->welcome_desc_am ?? 'NULL') . PHP_EOL;
