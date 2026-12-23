<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

echo "=== ADDING AMHARIC FIELDS TO CORRECT TABLE (setting_sups) ===" . PHP_EOL . PHP_EOL;

try {
    // Check if columns already exist
    $columns = DB::select('SHOW COLUMNS FROM setting_sups');
    $columnNames = array_column($columns, 'Field');
    
    // Add siteTitle_am if doesn't exist
    if (!in_array('siteTitle_am', $columnNames)) {
        DB::statement('ALTER TABLE setting_sups ADD COLUMN siteTitle_am VARCHAR(255) NULL AFTER siteTitle');
        echo "✅ Added column: siteTitle_am" . PHP_EOL;
    } else {
        echo "⚠️  Column siteTitle_am already exists" . PHP_EOL;
    }
    
    // Add SiteMoto_am if doesn't exist
    if (!in_array('SiteMoto_am', $columnNames)) {
        DB::statement('ALTER TABLE setting_sups ADD COLUMN SiteMoto_am VARCHAR(255) NULL AFTER SiteMoto');
        echo "✅ Added column: SiteMoto_am" . PHP_EOL;
    } else {
        echo "⚠️  Column SiteMoto_am already exists" . PHP_EOL;
    }
    
    // Add sitedescription_am if doesn't exist
    if (!in_array('sitedescription_am', $columnNames)) {
        DB::statement('ALTER TABLE setting_sups ADD COLUMN sitedescription_am TEXT NULL AFTER sitedescription');
        echo "✅ Added column: sitedescription_am" . PHP_EOL;
    } else {
        echo "⚠️  Column sitedescription_am already exists" . PHP_EOL;
    }
    
    // Add keywords_am if doesn't exist
    if (!in_array('keywords_am', $columnNames)) {
        DB::statement('ALTER TABLE setting_sups ADD COLUMN keywords_am TEXT NULL AFTER keywords');
        echo "✅ Added column: keywords_am" . PHP_EOL;
    } else {
        echo "⚠️  Column keywords_am already exists" . PHP_EOL;
    }
    
    echo PHP_EOL . "✅ Database updated successfully!" . PHP_EOL;
    
} catch (Exception $e) {
    echo "❌ Error: " . $e->getMessage() . PHP_EOL;
}
