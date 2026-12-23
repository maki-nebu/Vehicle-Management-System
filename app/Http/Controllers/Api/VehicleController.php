<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Car;
use App\Models\Driver;

/**
 * Save to: app/Http/Controllers/Api/VehicleController.php
 */
class VehicleController extends Controller
{
    /**
     * Get driver's assigned vehicles
     */
    public function driverVehicles($driverId)
    {
        $driver = Driver::findOrFail($driverId);

        // Get assigned vehicle
        $vehicles = [];
        
        if ($driver->assigned_car_id) {
            $car = Car::find($driver->assigned_car_id);
            if ($car) {
                $vehicles[] = [
                    'id' => $car->id,
                    'name' => $car->name ?? $car->make . ' ' . $car->model,
                    'code' => $car->plate_number ?? $car->registration_number,
                    'make' => $car->make,
                    'model' => $car->model,
                    'year' => $car->year,
                ];
            }
        }

        // If no assigned vehicle, return all available vehicles
        if (empty($vehicles)) {
            $cars = Car::all();
            foreach ($cars as $car) {
                $vehicles[] = [
                    'id' => $car->id,
                    'name' => $car->name ?? $car->make . ' ' . $car->model,
                    'code' => $car->plate_number ?? $car->registration_number,
                    'make' => $car->make,
                    'model' => $car->model,
                    'year' => $car->year,
                ];
            }
        }

        return response()->json($vehicles);
    }

    /**
     * Get all vehicles
     */
    public function index()
    {
        $cars = Car::all();
        $vehicles = [];

        foreach ($cars as $car) {
            $vehicles[] = [
                'id' => $car->id,
                'name' => $car->name ?? $car->make . ' ' . $car->model,
                'code' => $car->plate_number ?? $car->registration_number,
                'make' => $car->make,
                'model' => $car->model,
                'year' => $car->year,
                'status' => $car->status ?? 'available',
            ];
        }

        return response()->json($vehicles);
    }

    /**
     * Get single vehicle
     */
    public function show($id)
    {
        $car = Car::findOrFail($id);

        return response()->json([
            'id' => $car->id,
            'name' => $car->name ?? $car->make . ' ' . $car->model,
            'code' => $car->plate_number ?? $car->registration_number,
            'make' => $car->make,
            'model' => $car->model,
            'year' => $car->year,
            'status' => $car->status ?? 'available',
        ]);
    }
}
