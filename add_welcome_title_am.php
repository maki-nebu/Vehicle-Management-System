<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

echo "=== ADDING WELCOME TITLE AMHARIC FIELD ===" . PHP_EOL . PHP_EOL;

try {
    $columns = DB::select('SHOW COLUMNS FROM setting_sups');
    $columnNames = array_column($columns, 'Field');
    
    if (!in_array('welcome_title_am', $columnNames)) {
        DB::statement('ALTER TABLE setting_sups ADD COLUMN welcome_title_am VARCHAR(255) NULL AFTER welcome_title');
        echo "✅ Added column: welcome_title_am" . PHP_EOL;
    } else {
        echo "⚠️  Column welcome_title_am already exists" . PHP_EOL;
    }
    
    if (!in_array('welcome_desc_am', $columnNames)) {
        DB::statement('ALTER TABLE setting_sups ADD COLUMN welcome_desc_am TEXT NULL AFTER welcome_desc');
        echo "✅ Added column: welcome_desc_am" . PHP_EOL;
    } else {
        echo "⚠️  Column welcome_desc_am already exists" . PHP_EOL;
    }
    
    echo PHP_EOL . "✅ Database updated successfully!" . PHP_EOL;
    
} catch (Exception $e) {
    echo "❌ Error: " . $e->getMessage() . PHP_EOL;
}
