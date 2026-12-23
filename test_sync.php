<?php
// Direct database test without Laravel bootstrap
$host = '127.0.0.1';
$port = 3307;
$db = 'final1';
$user = 'root';
$pass = '';

try {
    $conn = new mysqli($host, $user, $pass, $db, $port);
    
    if ($conn->connect_error) {
        echo "Connection failed: " . $conn->connect_error . "\n";
        exit(1);
    }
    
    echo "=== DATABASE CONNECTION ===\n";
    echo "Connected to: $db\n\n";
    
    // Check tables
    echo "=== TABLE VERIFICATION ===\n";
    $tables = ['driver_locations', 'fuel_requests', 'trip_history'];
    
    foreach ($tables as $table) {
        $result = $conn->query("SELECT COUNT(*) as cnt FROM INFORMATION_SCHEMA.TABLES WHERE TABLE_SCHEMA='$db' AND TABLE_NAME='$table'");
        $row = $result->fetch_assoc();
        
        if ($row['cnt'] > 0) {
            echo "✓ $table EXISTS\n";
            
            // Get column info
            $cols = $conn->query("DESCRIBE $table");
            echo "  Columns:\n";
            while ($col = $cols->fetch_assoc()) {
                echo "    - {$col['Field']} ({$col['Type']})\n";
            }
        } else {
            echo "✗ $table MISSING\n";
        }
        echo "\n";
    }
    
    // Check data
    echo "=== DATA VERIFICATION ===\n";
    $locCount = $conn->query("SELECT COUNT(*) as cnt FROM driver_locations")->fetch_assoc();
    echo "driver_locations records: {$locCount['cnt']}\n";
    
    $fuelCount = $conn->query("SELECT COUNT(*) as cnt FROM fuel_requests")->fetch_assoc();
    echo "fuel_requests records: {$fuelCount['cnt']}\n";
    
    $tripCount = $conn->query("SELECT COUNT(*) as cnt FROM trip_history")->fetch_assoc();
    echo "trip_history records: {$tripCount['cnt']}\n";
    
    $conn->close();
    
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
    exit(1);
}
