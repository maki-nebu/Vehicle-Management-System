<?php

namespace App\Http\Controllers\VehicleManager;
 
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Car;
use App\Models\Driver;
use Illuminate\Support\Facades\Storage;


class CarController extends Controller
{
    public function __construct()
    {
        // Explicitly check for permission on 'vehicle_manager' guard, but fallback to admin if needed
        $this->middleware('permission:manage_cars,vehicle_manager');
    }

    public function index(Request $request)
    {
        $user = auth()->user();
        // Global Sync Availability before listing
        (new \App\Services\SmartProcessing\SmartFleetEngine())->syncAvailability($user->company_name ?? null);

        $query = Car::query();

        // If authenticated, limit to their company
        if ($user && isset($user->company_name)) {
            $query->where('company_name', $user->company_name);
        }

        // Generic search
        if ($request->has('search') && $request->search) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('plate_number', 'like', "%{$search}%")
                  ->orWhere('type', 'like', "%{$search}%");
            });
        }

        // Specific Column filters
        if ($request->has('name') && $request->name) {
            $query->where('name', 'like', "%{$request->name}%");
        }
        if ($request->has('plate') && $request->plate) {
            $query->where('plate_number', 'like', "%{$request->plate}%");
        }
        if ($request->has('type') && $request->type) {
            $query->where('type', 'like', "%{$request->type}%");
        }

        // Date filters
        if ($request->has('start_date') && $request->start_date) {
            $query->whereDate('created_at', '>=', $request->start_date);
        }
        if ($request->has('end_date') && $request->end_date) {
            $query->whereDate('created_at', '<=', $request->end_date);
        }

        // Status Filter (Available, In Use, Maintenance)
        if ($request->has('status') && $request->status) {
            $status = $request->status;
            if ($status == 'available') {
                $query->where('is_available', true)->whereIn('maintenance_status', ['none', 'scheduled']);
            } elseif ($status == 'in_use') {
                $query->where('is_available', false)->where('maintenance_status', 'none');
            } elseif ($status == 'maintenance') {
                $query->where(function($q) {
                    $q->where('maintenance_status', 'scheduled')
                      ->orWhere('maintenance_status', 'in_progress');
                });
            }
        }

        $cars = $query->paginate(15)->appends($request->all());
        return view('vehicle_manager.car.index', compact('cars'));
    }

    public function create()
    {
        $company = auth()->user()->company_name;
        $driversQuery = Driver::where('available', true);
        if ($company) {
             $driversQuery->where('company_name', $company);
        }
        $drivers = $driversQuery->get();
        return view('vehicle_manager.car.create', compact('drivers'));
    }


    public function show(Car $car)
    {
        // Security check
        $user = auth()->user();
        if ($user && isset($user->company_name) && $car->company_name !== $user->company_name) {
            abort(403, 'Unauthorized action.');
        }

        // Fetch recent requests/history for this vehicle
        $requests = \App\Models\VehicleRequest::where('vehicle_id', $car->id)
            ->with(['departmentHead', 'employee', 'driver'])
            ->latest()
            ->take(20)
            ->get();

        return view('vehicle_manager.car.show', compact('car', 'requests'));
    }

    /**
     * Download Trip Requests history for a specific car as PDF
     */
    public function downloadRequestsPdf(Car $car)
    {
        $user = auth()->user();
        if ($user && isset($user->company_name) && $car->company_name !== $user->company_name) {
            abort(403, 'Unauthorized action.');
        }

        $requests = \App\Models\VehicleRequest::where('vehicle_id', $car->id)
            ->with(['departmentHead', 'employee', 'driver'])
            ->latest()
            ->get();

        if (class_exists(\Barryvdh\DomPDF\Facade\Pdf::class)) {
            $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('vehicle_manager.car.requests_pdf', compact('car', 'requests'));
            return $pdf->download('car_requests_' . $car->plate_number . '.pdf');
        }

        return redirect()->back()->with('error', 'PDF library is missing.');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'plate_number' => 'required|string|max:20|unique:cars',
            'plate_country' => 'nullable|string|max:50',
            'plate_code' => 'nullable|string|max:20',
            'required_category' => 'required|in:public,cargo,automatic,motorcycle',
            'required_stage' => 'required|integer|min:1|max:3',
            'type' => 'required|string|max:50',
            'capacity' => 'required|integer|min:1',
            'fuel_capacity' => 'required|integer|min:1',
            'fuel_consumption' => 'required|numeric|min:0.1',
            'fuel_type' => 'required|string|in:Petrol,Diesel,Electric,Hybrid,CNG,LPG',
            'mileage' => 'nullable|integer|min:0',
            'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'is_available' => 'required|boolean',
            'is_available' => 'required|boolean',
            'assigned_driver_id' => 'required|exists:drivers,id',
        ]);
 
        $data = $request->except(['assigned_driver_id', 'is_available']);
        $data['is_available'] = $request->is_available;
        $data['is_active'] = 1;
        $data['maintenance_status'] = 'none';


        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('uploads/Car'), $filename);
            $data['image'] = $filename;
        }

        // Assign company name
        $user = auth()->user();
        if ($user && isset($user->company_name)) {
            $data['company_name'] = $user->company_name;
        }

        $car = Car::create($data);

        // Assign Driver
        if ($request->filled('assigned_driver_id')) {
            Driver::where('id', $request->assigned_driver_id)->update([
                'assigned_car_id' => $car->id,
                'available' => false
            ]);
        }
 
        return redirect()->route('vehicle_manager.cars.index')->with('success', 'Car added successfully and driver assigned!');

    }

    public function edit(Car $car)
    {
        // Security check
        $user = auth()->user();
        if ($user && isset($user->company_name) && $car->company_name !== $user->company_name) {
            abort(403, 'Unauthorized action.');
        }

        $company = auth()->user()->company_name;
        $driversQuery = Driver::where('available', true);
        if ($company) {
            $driversQuery->where('company_name', $company);
        }
        
        // Include the driver currently assigned to this car
        $currentDriver = Driver::where('assigned_car_id', $car->id)->first();
        $drivers = $driversQuery->get();
        if ($currentDriver && !$drivers->contains('id', $currentDriver->id)) {
            $drivers->push($currentDriver);
        }

        return view('vehicle_manager.car.edit', compact('car', 'drivers', 'currentDriver'));
    }


    public function update(Request $request, Car $car)
    {
        // Security check
        $user = auth()->user();
        if ($user && isset($user->company_name) && $car->company_name !== $user->company_name) {
            abort(403, 'Unauthorized action.');
        }
        $request->validate([
            'name' => 'required|string|max:255',
            'plate_number' => 'required|string|max:20|unique:cars,plate_number,' . $car->id,
            'plate_country' => 'nullable|string|max:50',
            'plate_code' => 'nullable|string|max:20',
            'required_category' => 'required|in:public,cargo,automatic,motorcycle',
            'required_stage' => 'required|integer|min:1|max:3',
            'type' => 'required|string|max:50',
            'capacity' => 'required|integer|min:1',
            'fuel_capacity' => 'required|integer|min:1',
            'fuel_consumption' => 'required|numeric|min:0.1',
            'fuel_type' => 'required|string|in:Petrol,Diesel,Electric,Hybrid,CNG,LPG',
            'mileage' => 'nullable|integer|min:0',
            'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'is_available' => 'required|boolean',
            'is_available' => 'required|boolean',
            'assigned_driver_id' => 'required|exists:drivers,id',
        ]);
 
        $data = $request->except(['assigned_driver_id', 'is_available']);
        $data['is_available'] = $request->is_available;


        if ($request->hasFile('image')) {
            // Delete old image
            if ($car->image && file_exists(public_path('uploads/Car/' . $car->image))) {
                unlink(public_path('uploads/Car/' . $car->image));
            }
            $file = $request->file('image');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('uploads/Car'), $filename);
            $data['image'] = $filename;
        }

        $car->update($data);

        // Sync Driver
        $newDriverId = $request->input('assigned_driver_id');
        $oldDriver = Driver::where('assigned_car_id', $car->id)->first();

        if (!$oldDriver || $oldDriver->id != $newDriverId) {
            // 1. Release old driver if exists
            if ($oldDriver) {
                $oldDriver->update(['assigned_car_id' => null, 'available' => true]);
            }
            // 2. Assign new driver
            Driver::where('id', $newDriverId)->update([
                'assigned_car_id' => $car->id,
                'available' => false
            ]);
        }
 
        return redirect()->route('vehicle_manager.cars.index')->with('success', 'Car updated and driver assignment refreshed!');

    }

    public function destroy(Car $car)
    {
        // Security check
        $user = auth()->user();
        if ($user && isset($user->company_name) && $car->company_name !== $user->company_name) {
            abort(403, 'Unauthorized action.');
        }
        if ($car->image) {
            Storage::disk('public')->delete($car->image);
        }
        $car->delete();
        return redirect()->route('vehicle_manager.cars.index')->with('success', 'Car deleted successfully!');
    }
}
