<?php
$cars = App\Models\Car::all();
echo "Total Cars: " . $cars->count() . "\n";
foreach($cars as $car) {
    echo "ID: " . $car->id . " | Name: [" . $car->name . "] | Type: [" . $car->type . "] | Avail: [" . $car->is_available . "] | Company: [" . $car->company_name . "]\n";
}
