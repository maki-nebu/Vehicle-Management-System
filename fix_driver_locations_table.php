<?php
require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make('Illuminate\Contracts\Http\Kernel');
$response = $kernel->handle($request = \Illuminate\Http\Request::capture());

echo "=== UPDATING driver_locations TABLE ===\n";

try {
    // Check if columns exist
    $schema = DB::getSchemaBuilder();
    
    if (!$schema->hasColumn('driver_locations', 'trip_id')) {
        echo "Adding trip_id column...\n";
        DB::statement("ALTER TABLE driver_locations ADD trip_id BIGINT UNSIGNED NULL AFTER driver_id");
    }
    
    if (!$schema->hasColumn('driver_locations', 'speed')) {
        echo "Adding speed column...\n";
        DB::statement("ALTER TABLE driver_locations ADD speed DECIMAL(8,2) DEFAULT 0 AFTER longitude");
    }
    
    if (!$schema->hasColumn('driver_locations', 'heading')) {
        echo "Adding heading column...\n";
        DB::statement("ALTER TABLE driver_locations ADD heading DECIMAL(8,2) DEFAULT 0 AFTER speed");
    }
    
    if (!$schema->hasColumn('driver_locations', 'accuracy')) {
        echo "Adding accuracy column...\n";
        DB::statement("ALTER TABLE driver_locations ADD accuracy DECIMAL(8,2) DEFAULT 0 AFTER heading");
    }
    
    if (!$schema->hasColumn('driver_locations', 'recorded_at')) {
        echo "Adding recorded_at column...\n";
        DB::statement("ALTER TABLE driver_locations ADD recorded_at TIMESTAMP NULL AFTER accuracy");
    }
    
    echo "✅ All columns added successfully!\n\n";
    
    // Show final structure
    echo "Final driver_locations structure:\n";
    $cols = DB::select('DESCRIBE driver_locations');
    foreach ($cols as $col) {
        echo "  - " . $col->Field . " (" . $col->Type . ")\n";
    }
    
} catch (\Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
?>
