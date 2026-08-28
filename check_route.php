<?php

use Illuminate\Support\Facades\Route;

require __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';

$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);

$response = $kernel->handle(
    $request = Illuminate\Http\Request::capture()
);

echo "Checking route: department.my_requests.export\n";
echo Route::has('department.my_requests.export') ? "EXISTS\n" : "DOES NOT EXIST\n";

$route = Route::getRoutes()->getByName('department.my_requests.export');
if ($route) {
    echo "Files: " . $route->uri() . "\n";
} else {
    echo "Route object not found.\n";
}
