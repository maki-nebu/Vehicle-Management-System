<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

echo "=== CHECKING AMHARIC COLUMNS IN setting_sups ===" . PHP_EOL . PHP_EOL;

$cols = DB::select('SHOW COLUMNS FROM setting_sups');
echo "Columns with '_am' or related:" . PHP_EOL;
foreach($cols as $c) {
    if(stripos($c->Field, '_am') !== false || $c->Field == 'SiteMoto' || $c->Field == 'siteTitle' || $c->Field == 'keywords' || $c->Field == 'sitedescription') {
        echo "  " . $c->Field . " (" . $c->Type . ")" . PHP_EOL;
    }
}
