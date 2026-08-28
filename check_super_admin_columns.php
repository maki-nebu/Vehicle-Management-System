<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

echo "BUREAUS:\n";
foreach(App\Models\Bureau::all() as $b) {
    echo "- [" . $b->name . "]\n";
}

echo "\nLOGGED IN USER:\n";
$user = auth()->user();
if($user) {
    echo "Class: " . get_class($user) . "\n";
    echo "ID: " . $user->id . "\n";
    echo "Company: " . ($user->company_name ?? 'NULL') . "\n";
} else {
    echo "No user logged in via CLI.\n";
}
