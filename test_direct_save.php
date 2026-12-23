<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

echo "=== DIRECT DATABASE TEST ===" . PHP_EOL . PHP_EOL;

$setting = \App\Models\SettingSup::first();

echo "Testing lowercase siteMoto_am (database column name):" . PHP_EOL;
$setting->siteMoto_am = 'ውጤታማ የአጓጓዥ አስተዳደር';
$result = $setting->save();
echo "Save result: " . ($result ? 'TRUE' : 'FALSE') . PHP_EOL;

$setting->refresh();
echo "siteMoto_am (lowercase) = " . ($setting->siteMoto_am ?? 'NULL') . PHP_EOL;
echo "SiteMoto_am (uppercase) = " . ($setting->SiteMoto_am ?? 'NULL') . PHP_EOL;

// Check raw attributes
echo PHP_EOL . "Raw attributes:" . PHP_EOL;
$attributes = $setting->getAttributes();
echo "  siteMoto_am = " . ($attributes['siteMoto_am'] ?? 'NOT FOUND') . PHP_EOL;

// Direct DB query
echo PHP_EOL . "Direct DB query:" . PHP_EOL;
$raw = DB::table('setting_sups')->where('id', $setting->id)->first();
echo "  siteMoto_am = " . ($raw->siteMoto_am ?? 'NOT FOUND') . PHP_EOL;
