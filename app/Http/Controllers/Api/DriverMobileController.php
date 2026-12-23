<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Car;
use App\Models\Complaint;
use App\Models\Driver;
use App\Models\EmployeeRequest;
use App\Models\FuelRequest;
use App\Models\Notification;
use App\Models\Setting;
use App\Models\VehicleRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DriverMobileController extends Controller
{
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        $driver = Driver::whereRaw('LOWER(email) = ?', [strtolower(trim($request->email))])->first();
        if (!$driver || !Hash::check($request->password, $driver->password)) {
            return response()->json(['success' => false, 'message' => 'Invalid email or password.'], 401);
        }

        return response()->json([
            'success' => true,
            'driver' => $this->driverPayload($driver),
        ]);
    }

    public function dashboard($id)
    {
        $driver = $this->driverOrFail($id);
        if ($driver instanceof \Illuminate\Http\JsonResponse) {
            return $driver;
        }

        $assigned = $this->openTrips($driver->id)->count();
        $completed = VehicleRequest::where('driver_id', $driver->id)->whereIn('trip_status', ['finished', 'completed'])->count()
            + EmployeeRequest::where('driver_id', $driver->id)->whereIn('trip_status', ['finished', 'completed'])->count();
        $total = VehicleRequest::where('driver_id', $driver->id)->count()
            + EmployeeRequest::where('driver_id', $driver->id)->count();
        $pendingFuel = FuelRequest::where('driver_id', $driver->id)->where('status', 'pending')->count();

        return response()->json([
            'success' => true,
            'stats' => [
                'assigned_trips' => $assigned,
                'completed_trips' => $completed,
                'pending_fuel' => $pendingFuel,
                'total_trips' => $total,
            ],
        ]);
    }

    public function assignedTrips($id)
    {
        $driver = $this->driverOrFail($id);
        if ($driver instanceof \Illuminate\Http\JsonResponse) {
            return $driver;
        }

        $trips = $this->openTrips($driver->id)->map(function ($trip) {
            return $this->mapTrip($trip['model'], $trip['type']);
        })->values();

        return response()->json(['success' => true, 'trips' => $trips]);
    }

    public function activeTrip($id)
    {
        $driver = $this->driverOrFail($id);
        if ($driver instanceof \Illuminate\Http\JsonResponse) {
            return $driver;
        }

        $found = $this->findActive($driver->id);
        return response()->json([
            'success' => true,
            'trip' => $found ? $this->mapTrip($found['model'], $found['type']) : null,
        ]);
    }

    public function tripHistory($id)
    {
        $driver = $this->driverOrFail($id);
        if ($driver instanceof \Illuminate\Http\JsonResponse) {
            return $driver;
        }

        $rows = collect();
        foreach (VehicleRequest::with(['employee', 'departmentHead', 'vehicle'])->where('driver_id', $driver->id)->whereIn('trip_status', ['finished', 'completed'])->latest()->get() as $trip) {
            $rows->push($this->mapTrip($trip, 'vehicle'));
        }
        foreach (EmployeeRequest::with(['employee', 'vehicle'])->where('driver_id', $driver->id)->whereIn('trip_status', ['finished', 'completed'])->latest()->get() as $trip) {
            $rows->push($this->mapTrip($trip, 'employee'));
        }

        return response()->json([
            'success' => true,
            'trips' => $rows->sortByDesc('trip_end_time')->values(),
        ]);
    }

    public function startTrip(Request $request, $id, $tripId)
    {
        $driver = $this->driverOrFail($id);
        if ($driver instanceof \Illuminate\Http\JsonResponse) {
            return $driver;
        }

        $request->validate(['initial_fuel' => 'required|numeric|min:0|max:1000']);
        $found = $this->findOwnedTrip($driver->id, $tripId);
        if (!$found) {
            return response()->json(['success' => false, 'message' => 'Trip not found.'], 404);
        }

        $trip = $found['model'];
        if ($trip->trip_status === 'started') {
            return response()->json(['success' => false, 'message' => 'This trip has already been started.']);
        }
        if (in_array($trip->trip_status, ['finished', 'completed'], true) || $trip->status === 'completed') {
            return response()->json(['success' => false, 'message' => 'This trip is already completed.']);
        }
        if ($this->findActive($driver->id)) {
            return response()->json(['success' => false, 'message' => 'Finish the trip that is already in progress first.']);
        }

        $trip->trip_status = 'started';
        $trip->trip_start_time = now();
        $trip->initial_fuel = $request->initial_fuel;
        $trip->save();

        $driver->available = false;
        $driver->save();

        if ($trip->vehicle_id) {
            Car::where('id', $trip->vehicle_id)->update(['is_available' => false]);
        }

        return response()->json(['success' => true, 'message' => 'Trip started.', 'trip' => $this->mapTrip($trip->fresh(), $found['type'])]);
    }

    public function endTrip($id, $tripId)
    {
        $driver = $this->driverOrFail($id);
        if ($driver instanceof \Illuminate\Http\JsonResponse) {
            return $driver;
        }

        $found = $this->findOwnedTrip($driver->id, $tripId);
        if (!$found) {
            return response()->json(['success' => false, 'message' => 'Trip not found.'], 404);
        }

        $trip = $found['model'];
        $end = now();
        $start = $trip->trip_start_time ? \Carbon\Carbon::parse($trip->trip_start_time) : $end;
        $hours = abs($end->diffInRealMinutes($start)) / 60;

        $trip->trip_status = 'finished';
        $trip->status = 'completed';
        $trip->trip_end_time = $end;
        $trip->fuel_waste = round($hours * 8, 2);
        $trip->save();

        $driver->available = true;
        $driver->save();
        if ($trip->vehicle_id) {
            Car::where('id', $trip->vehicle_id)->update(['is_available' => true]);
        }

        return response()->json(['success' => true, 'message' => 'Trip finished.', 'trip' => $this->mapTrip($trip->fresh(), $found['type'])]);
    }

    public function notifications($id)
    {
        $driver = $this->driverOrFail($id);
        if ($driver instanceof \Illuminate\Http\JsonResponse) {
            return $driver;
        }

        $rows = Notification::where('user_id', $driver->id)
            ->where('user_type', Driver::class)
            ->latest()
            ->take(40)
            ->get()
            ->map(function ($n) {
                return [
                    'id' => $n->id,
                    'title' => $n->title ?: 'Notification',
                    'message' => $n->message,
                    'type' => $n->type,
                    'created_at' => optional($n->created_at)->toIso8601String(),
                    'is_read' => (bool) $n->is_read,
                ];
            });

        return response()->json(['success' => true, 'notifications' => $rows]);
    }

    public function markNotificationsRead($id)
    {
        $driver = $this->driverOrFail($id);
        if ($driver instanceof \Illuminate\Http\JsonResponse) {
            return $driver;
        }

        Notification::where('user_id', $driver->id)
            ->where('user_type', Driver::class)
            ->where('is_read', false)
            ->update(['is_read' => true]);

        return response()->json(['success' => true]);
    }

    public function profile($id)
    {
        $driver = $this->driverOrFail($id);
        if ($driver instanceof \Illuminate\Http\JsonResponse) {
            return $driver;
        }

        return response()->json(['success' => true, 'driver' => $this->driverPayload($driver)]);
    }

    public function updateProfile(Request $request, $id)
    {
        $driver = $this->driverOrFail($id);
        if ($driver instanceof \Illuminate\Http\JsonResponse) {
            return $driver;
        }

        $data = $request->validate([
            'name' => 'nullable|string|max:255',
            'phone' => 'nullable|string|max:30',
            'password' => 'nullable|string|min:6',
        ]);

        if (!empty($data['name'])) {
            $driver->name = $data['name'];
        }
        if (array_key_exists('phone', $data)) {
            $driver->phone = $data['phone'];
        }
        if (!empty($data['password'])) {
            $driver->password = Hash::make($data['password']);
        }
        $driver->save();

        return response()->json(['success' => true, 'driver' => $this->driverPayload($driver), 'message' => 'Profile updated.']);
    }

    public function fuelRequests($id)
    {
        $driver = $this->driverOrFail($id);
        if ($driver instanceof \Illuminate\Http\JsonResponse) {
            return $driver;
        }

        $rows = FuelRequest::with('car')->where('driver_id', $driver->id)->latest()->get()->map(function ($row) {
            return [
                'id' => $row->id,
                'car_id' => $row->car_id,
                'vehicle' => optional($row->car)->name,
                'plate_number' => optional($row->car)->plate_number,
                'liters_requested' => $row->liters_requested,
                'price_per_liter' => $row->price_per_liter,
                'total_price' => $row->total_price,
                'current_fuel_level' => $row->current_fuel_level,
                'current_mileage' => $row->current_mileage,
                'reason' => $row->reason,
                'status' => $row->status,
                'created_at' => optional($row->created_at)->toIso8601String(),
            ];
        });

        return response()->json(['success' => true, 'requests' => $rows]);
    }

    public function storeFuel(Request $request, $id)
    {
        $driver = $this->driverOrFail($id);
        if ($driver instanceof \Illuminate\Http\JsonResponse) {
            return $driver;
        }

        $data = $request->validate([
            'car_id' => 'nullable|integer',
            'current_fuel_level' => 'nullable|numeric|min:0|max:100',
            'liters_requested' => 'required|numeric|min:1|max:200',
            'price_per_liter' => 'nullable|numeric|min:0',
            'total_price' => 'nullable|numeric|min:0',
            'reason' => 'nullable|string|max:500',
            'current_mileage' => 'nullable|numeric|min:0',
        ]);

        $carId = $data['car_id'] ?? $driver->assigned_car_id;
        if (!$carId || !Car::where('id', $carId)->exists()) {
            return response()->json(['success' => false, 'message' => 'No vehicle is assigned to this driver.'], 422);
        }

        $fuel = FuelRequest::create([
            'driver_id' => $driver->id,
            'car_id' => $carId,
            'liters_requested' => $data['liters_requested'],
            'reason' => $data['reason'] ?? null,
            'current_fuel_level' => $data['current_fuel_level'] ?? 0,
            'current_mileage' => $data['current_mileage'] ?? null,
            'price_per_liter' => $data['price_per_liter'] ?? 0,
            'total_price' => $data['total_price'] ?? 0,
            'status' => 'pending',
            'company_name' => $driver->company_name,
        ]);

        return response()->json(['success' => true, 'message' => 'Fuel request submitted.', 'request' => ['id' => $fuel->id]]);
    }

    public function updateFuel(Request $request, $id, $requestId)
    {
        $driver = $this->driverOrFail($id);
        if ($driver instanceof \Illuminate\Http\JsonResponse) {
            return $driver;
        }

        $fuel = FuelRequest::where('id', $requestId)->where('driver_id', $driver->id)->first();
        if (!$fuel) {
            return response()->json(['success' => false, 'message' => 'Fuel request not found.'], 404);
        }
        if ($fuel->status !== 'pending') {
            return response()->json(['success' => false, 'message' => 'Only a pending request can be edited.'], 422);
        }

        $data = $request->validate([
            'liters_requested' => 'nullable|numeric|min:1|max:200',
            'price_per_liter' => 'nullable|numeric|min:0',
            'total_price' => 'nullable|numeric|min:0',
            'reason' => 'nullable|string|max:500',
            'current_fuel_level' => 'nullable|numeric|min:0|max:100',
            'current_mileage' => 'nullable|numeric|min:0',
        ]);
        $fuel->fill($data);
        $fuel->save();

        return response()->json(['success' => true, 'message' => 'Fuel request updated.']);
    }

    public function deleteFuel($id, $requestId)
    {
        $driver = $this->driverOrFail($id);
        if ($driver instanceof \Illuminate\Http\JsonResponse) {
            return $driver;
        }

        $fuel = FuelRequest::where('id', $requestId)->where('driver_id', $driver->id)->first();
        if (!$fuel) {
            return response()->json(['success' => false, 'message' => 'Fuel request not found.'], 404);
        }
        if ($fuel->status !== 'pending') {
            return response()->json(['success' => false, 'message' => 'Only a pending request can be deleted.'], 422);
        }
        $fuel->delete();

        return response()->json(['success' => true, 'message' => 'Fuel request deleted.']);
    }

    public function complaints($id)
    {
        $driver = $this->driverOrFail($id);
        if ($driver instanceof \Illuminate\Http\JsonResponse) {
            return $driver;
        }

        $rows = Complaint::where('complainer_id', $driver->id)
            ->where('complainer_type', Driver::class)
            ->latest()
            ->get()
            ->map(function ($row) {
                return [
                    'id' => $row->id,
                    'subject' => $row->subject,
                    'message' => $row->message,
                    'status' => $row->status,
                    'priority' => $row->priority,
                    'created_at' => optional($row->created_at)->toIso8601String(),
                ];
            });

        return response()->json(['success' => true, 'complaints' => $rows]);
    }

    public function storeComplaint(Request $request, $id)
    {
        $driver = $this->driverOrFail($id);
        if ($driver instanceof \Illuminate\Http\JsonResponse) {
            return $driver;
        }

        $data = $request->validate([
            'subject' => 'required|string|max:255',
            'message' => 'required|string',
            'priority' => 'nullable|string|max:30',
        ]);

        $complaint = Complaint::create([
            'complainer_id' => $driver->id,
            'complainer_type' => Driver::class,
            'subject' => $data['subject'],
            'message' => $data['message'],
            'priority' => $data['priority'] ?? 'normal',
            'status' => 'pending',
            'company_name' => $driver->company_name,
        ]);

        return response()->json(['success' => true, 'message' => 'Complaint sent.', 'complaint' => ['id' => $complaint->id]]);
    }

    public function updateLocation(Request $request, $id)
    {
        $driver = $this->driverOrFail($id);
        if ($driver instanceof \Illuminate\Http\JsonResponse) {
            return $driver;
        }

        $data = $request->validate([
            'latitude' => 'required|numeric',
            'longitude' => 'required|numeric',
        ]);

        if (DB::getSchemaBuilder()->hasTable('driver_locations')) {
            DB::table('driver_locations')->insert([
                'driver_id' => $driver->id,
                'latitude' => $data['latitude'],
                'longitude' => $data['longitude'],
                'recorded_at' => now(),
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        return response()->json(['success' => true]);
    }

    private function driverOrFail($id)
    {
        $driver = Driver::find($id);
        if (!$driver) {
            return response()->json(['success' => false, 'message' => 'Driver not found.'], 404);
        }
        return $driver;
    }

    private function driverPayload(Driver $driver)
    {
        $car = $driver->assigned_car_id ? Car::find($driver->assigned_car_id) : null;
        $setting = Setting::whereRaw('LOWER(company_name) = ?', [mb_strtolower((string) $driver->company_name)])->first();
        $logo = '';
        if ($setting && !empty($setting->logo_transparent)) {
            $logo = asset('uploads/Setting/' . $setting->logo_transparent);
        }

        return [
            'id' => $driver->id,
            'name' => $driver->name,
            'email' => $driver->email,
            'phone' => $driver->phone ?? '',
            'license_number' => $driver->license_number ?? '',
            'license_category' => $driver->license_category ?? '',
            'license_stage' => $driver->license_stage ?? '',
            'company_name' => $driver->company_name ?? '',
            'company_logo' => $logo,
            'car_id' => $car->id ?? null,
            'car_name' => $car->name ?? 'Not Assigned',
            'car_plate' => $car->plate_number ?? 'Not Assigned',
            'available' => (bool) $driver->available,
        ];
    }

    private function openTrips($driverId)
    {
        $open = ['not_started', 'started', 'scheduled', 'pending'];
        $rows = collect();
        $vehicle = VehicleRequest::with(['employee', 'departmentHead', 'vehicle'])
            ->where('driver_id', $driverId)
            ->where('status', 'approved')
            ->where(function ($q) use ($open) {
                $q->whereIn('trip_status', $open)->orWhereNull('trip_status');
            })->latest()->get();
        foreach ($vehicle as $trip) {
            $rows->push(['model' => $trip, 'type' => 'vehicle']);
        }
        $employee = EmployeeRequest::with(['employee', 'vehicle'])
            ->where('driver_id', $driverId)
            ->where('status', 'approved')
            ->where(function ($q) use ($open) {
                $q->whereIn('trip_status', $open)->orWhereNull('trip_status');
            })->latest()->get();
        foreach ($employee as $trip) {
            $rows->push(['model' => $trip, 'type' => 'employee']);
        }
        return $rows->sortByDesc(function ($row) {
            return optional($row['model']->created_at)->timestamp ?? 0;
        })->values();
    }

    private function findActive($driverId)
    {
        $vehicle = VehicleRequest::with(['employee', 'departmentHead', 'vehicle'])
            ->where('driver_id', $driverId)->where('trip_status', 'started')->latest('trip_start_time')->first();
        if ($vehicle) {
            return ['model' => $vehicle, 'type' => 'vehicle'];
        }
        $employee = EmployeeRequest::with(['employee', 'vehicle'])
            ->where('driver_id', $driverId)->where('trip_status', 'started')->latest('trip_start_time')->first();
        if ($employee) {
            return ['model' => $employee, 'type' => 'employee'];
        }
        return null;
    }

    private function findOwnedTrip($driverId, $tripId)
    {
        $vehicle = VehicleRequest::where('id', $tripId)->where('driver_id', $driverId)->first();
        $employee = EmployeeRequest::where('id', $tripId)->where('driver_id', $driverId)->first();
        if ($vehicle && $employee) {
            if ($vehicle->trip_status === 'started') {
                return ['model' => $vehicle, 'type' => 'vehicle'];
            }
            if ($employee->trip_status === 'started') {
                return ['model' => $employee, 'type' => 'employee'];
            }
        }
        if ($vehicle) {
            return ['model' => $vehicle, 'type' => 'vehicle'];
        }
        if ($employee) {
            return ['model' => $employee, 'type' => 'employee'];
        }
        return null;
    }

    private function mapTrip($trip, $type)
    {
        $status = $trip->trip_status ?: 'pending';
        if (in_array($status, ['not_started', 'scheduled'], true)) {
            $status = 'pending';
        }
        if (in_array($status, ['finished', 'completed'], true)) {
            $status = 'completed';
        }
        $passenger = $trip->passenger_name;
        if (!$passenger && isset($trip->employee)) {
            $passenger = optional($trip->employee)->name;
        }
        if (!$passenger && isset($trip->departmentHead)) {
            $passenger = optional($trip->departmentHead)->name;
        }
        $minutes = null;
        if ($trip->trip_start_time && $trip->trip_end_time) {
            $minutes = \Carbon\Carbon::parse($trip->trip_start_time)->diffInMinutes(\Carbon\Carbon::parse($trip->trip_end_time));
        }

        return [
            'id' => $trip->id,
            'request_type' => $type,
            'start_location' => $trip->start_location ?? '',
            'end_location' => $trip->end_location ?? ($trip->destination ?? ''),
            'purpose' => $trip->purpose ?? '',
            'passenger_name' => $passenger ?: 'N/A',
            'scheduled_time' => optional($trip->start_at ?? $trip->created_at)->toIso8601String(),
            'trip_status' => $status,
            'trip_start_time' => optional($trip->trip_start_time)->toIso8601String(),
            'trip_end_time' => optional($trip->trip_end_time)->toIso8601String(),
            'fuel_used' => $trip->fuel_waste,
            'duration_minutes' => $minutes,
        ];
    }
}
