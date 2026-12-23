<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

echo "=== CHECKING SETTINGS TABLES ===" . PHP_EOL . PHP_EOL;

$tables = DB::select('SHOW TABLES');
echo "Tables with 'setting' in name:" . PHP_EOL;
foreach($tables as $t) {
    $tableName = array_values((array)$t)[0];
    if(stripos($tableName, 'setting') !== false) {
        echo "  - " . $tableName . PHP_EOL;
    }
}

echo PHP_EOL . "SettingSup model uses table: " . (new \App\Models\SettingSup)->getTable() . PHP_EOL;
