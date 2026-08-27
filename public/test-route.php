<?php
// Simple test to check if Laravel routing works
require __DIR__.'/../vendor/autoload.php';

$app = require_once __DIR__.'/../bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

echo "Testing Password Recovery Route\n";
echo "================================\n\n";

// Check if route exists
$routeExists = Route::has('password.recovery');
echo "Route 'password.recovery' exists: " . ($routeExists ? 'YES' : 'NO') . "\n";

if ($routeExists) {
    $url = route('password.recovery');
    echo "URL: " . $url . "\n";
}

// List all routes matching 'forgot'
echo "\nAll routes containing 'forgot':\n";
$routes = Route::getRoutes();
foreach ($routes as $route) {
    if (str_contains($route->uri(), 'forgot')) {
        echo "  - " . $route->uri() . " => " . $route->getName() . "\n";
    }
}

echo "\n\nNow try accessing: http://127.0.0.1:8000/forgot-password\n";
