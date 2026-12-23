<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

echo "=== TESTING SiteMoto_am FIELD ===" . PHP_EOL . PHP_EOL;

$setting = \App\Models\SettingSup::first();

echo "Before:" . PHP_EOL;
echo "  SiteMoto_am = " . ($setting->SiteMoto_am ?? 'NULL') . PHP_EOL . PHP_EOL;

// Try to save
$setting->SiteMoto_am = 'ውጤታማ የአጓጓዥ አስተዳደር';
echo "Setting SiteMoto_am to: ውጤታማ የአጓጓዥ አስተዳደር" . PHP_EOL;
$result = $setting->save();
echo "Save returned: " . ($result ? 'TRUE' : 'FALSE') . PHP_EOL . PHP_EOL;

// Refresh and check
$setting->refresh();
echo "After refresh:" . PHP_EOL;
echo "  SiteMoto_am = " . ($setting->SiteMoto_am ?? 'NULL') . PHP_EOL;

// Check if column exists
$columns = DB::select('SHOW COLUMNS FROM settings_sups WHERE Field = "SiteMoto_am"');
echo PHP_EOL . "Column exists in database: " . (count($columns) > 0 ? 'YES' : 'NO') . PHP_EOL;
if (count($columns) > 0) {
    echo "  Type: " . $columns[0]->Type . PHP_EOL;
    echo "  Null: " . $columns[0]->Null . PHP_EOL;
}
