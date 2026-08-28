<?php
require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Notification;

$nots = Notification::whereIn('type', ['trip_assigned', 'request_status_update', 'fuel_approved', 'fuel_task_assigned'])->get();
foreach($nots as $n) {
    echo "ID: $n->id | UserID: $n->user_id | UserType: $n->user_type | Type: $n->type | Message: $n->message\n";
}
