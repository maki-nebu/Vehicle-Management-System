<?php

namespace App\Http\Controllers\VehicleManager;

use App\Http\Controllers\Controller;
use App\Models\Car;
use App\Models\Director;
use App\Models\Driver;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DirectorCarAssignmentController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:manage_cars,vehicle_manager');
    }

    public function index(Request $request)
    {
        $company = Auth::guard('vehicle_manager')->user()->company_name;
        $query = Director::where('company_name', $company)->latest();

        // Specific Filters
        if ($request->filled('name')) {
            $query->where('director_name', 'like', "%{$request->name}%");
        }
        if ($request->has('status') && $request->status !== null && $request->status !== '') {
            if ($request->status == 'assigned') {
                $query->whereNotNull('plate_number')->where('plate_number', '!=', '');
            } elseif ($request->status == 'not_assigned') {
                $query->where(function($q) {
                    $q->whereNull('plate_number')->orWhere('plate_number', '');
                });
            }
        }

        $directors = $query->paginate(15);
        
        // Fetch only AVAILABLE cars and drivers for new assignments
        $availableCars = Car::where('company_name', $company)
            ->where('is_active', true)
            ->where('is_available', true)
            ->with('driver')
            ->get();
            
        $availableDrivers = Driver::where('company_name', $company)
            ->where('available', true)
            ->get();
        
        // For the modal, we still need all cars/drivers to handle reassignments
        $allCars = Car::where('company_name', $company)
            ->where('is_active', true)
            ->with('driver')
            ->get();
        $allDrivers = Driver::where('company_name', $company)->get();

        return view('vehicle_manager.director_assignment.index', compact(
            'directors', 
            'availableCars', 
            'availableDrivers',
            'allCars',
            'allDrivers'
        ));
    }

    public function assign(Request $request, $id)
    {
        $request->validate([
            'car_id' => 'required|exists:cars,id',
            'driver_id' => 'required|exists:drivers,id' // Now required based on your description
        ]);

        $director = Director::findOrFail($id);
        $car = Car::findOrFail($request->car_id);
        $driver = Driver::findOrFail($request->driver_id);

        // 1. Release previous resources if any
        if ($director->plate_number) {
            Car::where('plate_number', $director->plate_number)->update(['is_available' => true]);
        }
        if ($director->driver_name) {
            Driver::where('name', $director->driver_name)->update(['available' => true]);
        }

        // 2. Assign new resources
        $director->update([
            'car_name' => $car->name,
            'plate_number' => $car->plate_number,
            'car_type' => $car->type,
            'driver_name' => $driver->name
        ]);

        // 3. Mark resources as unavailable
        $car->update(['is_available' => false]);
        $driver->update(['available' => false]);

        return back()->with('success', 'Car and Driver assigned to director successfully.');
    }

    public function release($id)
    {
        $director = Director::findOrFail($id);

        if ($director->plate_number) {
            Car::where('plate_number', $director->plate_number)->update(['is_available' => true]);
        }
        
        if ($director->driver_name) {
            Driver::where('name', $director->driver_name)->update(['available' => true]);
        }

        $director->update([
            'car_name' => null,
            'plate_number' => null,
            'car_type' => null,
            'driver_name' => null
        ]);

        return back()->with('success', 'Resources released from director successfully.');
    }
}
