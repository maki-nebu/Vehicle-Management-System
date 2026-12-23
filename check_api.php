<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();
$user = App\Models\Driver::where('email', 'joni@gmail.com')->first();
$request = Illuminate\Http\Request::create('/driver/dashboard', 'GET');
$request->setUserResolver(function() use ($user) { return $user; });
$controller = app(App\Http\Controllers\Api\DriverApiController::class);
$response = $controller->dashboard($request);
echo json_encode($response->getData());
