<?php
require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make('Illuminate\Contracts\Http\Kernel');
$response = $kernel->handle($request = \Illuminate\Http\Request::capture());

echo "=== DRIVER LOCATIONS TABLE ===\n";

$cols = DB::select('DESCRIBE driver_locations');
foreach ($cols as $col) {
    echo $col->Field . " - " . $col->Type . "\n";
}

echo "\n=== SAMPLE DATA ===\n";
$samples = DB::table('driver_locations')
    ->orderBy('recorded_at', 'desc')
    ->limit(5)
    ->get();

echo "Latest locations: " . count($samples) . "\n";
foreach ($samples as $loc) {
    echo "Driver $loc->driver_id: Lat=$loc->latitude, Lon=$loc->longitude, Trip=$loc->trip_id, Time=$loc->recorded_at\n";
}
?>
