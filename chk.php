<?php
$cars = App\Models\Car::all();
foreach($cars as $car) {
    echo "ID: " . $car->id . " | Name: " . $car->name . " | Image: [" . $car->image . "]\n";
}
