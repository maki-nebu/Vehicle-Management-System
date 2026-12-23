<?php
namespace App\Http\Controllers\VehicleManager;

use App\Http\Controllers\Controller;
use App\Models\Driver;
use App\Rules\UniqueGlobalActor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class DriverController extends Controller
{
    public function __construct()
    {
        // Explicitly check for permission on 'vehicle_manager' guard
        $this->middleware('permission:manage_drivers,vehicle_manager');
    }

    public function index(Request $request)
    {
        // Global Sync Availability before listing
        (new \App\Services\SmartProcessing\SmartFleetEngine())->syncAvailability(auth()->user()->company_name ?? null);

        $query = Driver::with('assignedCar')->latest();
        if (auth()->user()->company_name) {
            $query->where('company_name', auth()->user()->company_name);
        }

        // Column-specific filters
        if ($request->has('name') && $request->name) {
            $query->where('name', 'like', "%{$request->name}%");
        }

        if ($request->has('email') && $request->email) {
            $query->where('email', 'like', "%{$request->email}%");
        }

        if ($request->has('phone') && $request->phone) {
            $query->where('phone_numbers', 'like', "%{$request->phone}%");
        }

        if ($request->has('license') && $request->license) {
            $query->where('license_number', 'like', "%{$request->license}%");
        }

        if ($request->has('start_date') && $request->start_date) {
            $query->whereDate('created_at', '>=', $request->start_date);
        }

        if ($request->has('end_date') && $request->end_date) {
            $query->whereDate('created_at', '<=', $request->end_date);
        }

        // Status filter
        if ($request->has('status')) {
            if ($request->status == 'assigned') {
                $query->where('available', false);
            } elseif ($request->status == 'not_assigned') {
                $query->where('available', true);
            }
        }

        $drivers = $query->paginate(10)->appends($request->except('page'));
        return view('vehicle_manager.driver.index', compact('drivers'));
    }

    public function create()
    {
        $company = auth()->user()->company_name;
        $carsQuery = \App\Models\Car::where('is_available', true)->where('is_active', true);
        if ($company) {
             $carsQuery->where('company_name', $company);
        }
        $cars = $carsQuery->get();
        return view('vehicle_manager.driver.create', compact('cars'));
    }

    public function store(Request $request)
    {
        // Construct phone numbers
        $phones = [];
        if ($request->has('phone_digits')) {
            foreach ($request->phone_digits as $key => $digit) {
                $prefix = $request->phone_prefix[$key] ?? '9';
                $phones[] = '+251 ' . $prefix . $digit;
            }
        }
        $request->merge(['phone_numbers' => $phones]);

        $request->validate([
            'name'           => ['required', 'string', 'max:255', 'regex:/^[a-zA-Z\s\/\.]+$/'],
            'email'          => ['required', 'email', new UniqueGlobalActor('email')],
            'password'       => 'required|string|min:8',
            'gender'         => 'required|in:Male,Female',
            'license_number' => 'required|digits:6|unique:drivers,license_number',
            'license_category' => 'required|in:public,cargo,automatic,motorcycle',
            'license_stage' => 'required|integer|min:1|max:3',

            'assigned_car_id' => 'required|exists:cars,id',

            'phone_numbers'  => 'required|array|min:1',
            'phone_numbers.*' => ['required', 'regex:/^\+251\s(9|7)\d{8}$/', 'distinct', new UniqueGlobalActor('phone_numbers')],
            'profile_photo'  => 'nullable|image|max:2048',
        ], [
            'name.regex' => 'The name cannot contain numbers.',
            'phone_numbers.*.regex' => 'Phone numbers must be valid (+251 9... or +251 7... and 8 digits).',
        ]);

        $data = [
            'company_name'   => auth()->user()->company_name,
            'name'           => $request->name,
            'email'          => $request->email,
            'password'       => Hash::make($request->password),
            'gender'         => $request->gender,
            'phone_numbers'  => $phones,
            'license_number' => $request->license_number,
            'license_category' => $request->license_category,
            'license_stage' => $request->license_stage,
        ];

        if ($request->hasFile('profile_photo')) {
            $data['profile_photo'] = \App\Support\ProfilePhoto::store($request->file('profile_photo'), 'drivers');
        }

        // Handle Car Assignment
        if ($request->filled('assigned_car_id')) {
            $data['assigned_car_id'] = $request->assigned_car_id;
            // Mark car as unavailable
            \App\Models\Car::where('id', $request->assigned_car_id)->update(['is_available' => false]);
        }

        Driver::create($data);

        $notice = \App\Services\AccountNotifier::registered(
            $request->email,
            $request->name,
            $request->password,
            'Driver',
            $data['company_name'] ?? null,
            $phones[0] ?? null,
            true
        );

        return redirect()->route('vehicle_manager.driver.index')->with('success', 'Driver registered successfully.' . $notice);
    }

    public function edit($id)
    {
        $driver = Driver::findOrFail($id);
        
        $company = auth()->user()->company_name;
        $carsQuery = \App\Models\Car::where('is_active', true)
            ->where(function($q) use ($driver) {
                $q->where('is_available', true);
                if ($driver->assigned_car_id) {
                    $q->orWhere('id', $driver->assigned_car_id);
                }
            });
 
        if ($company) {
             $carsQuery->where('company_name', $company);
        }

        
        $cars = $carsQuery->get();

        return view('vehicle_manager.driver.edit', compact('driver', 'cars'));
    }

    public function update(Request $request, $id)
    {
        $driver = Driver::findOrFail($id);

        // Construct phone numbers
        $phones = [];
        if ($request->has('phone_digits')) {
            foreach ($request->phone_digits as $key => $digit) {
                $prefix = $request->phone_prefix[$key] ?? '9';
                $phones[] = '+251 ' . $prefix . $digit;
            }
        }
        $request->merge(['phone_numbers' => $phones]);

        $request->validate([
            'name'           => ['required', 'string', 'max:255', 'regex:/^[a-zA-Z\s\/\.]+$/'],
            'email'          => ['required', 'email', new UniqueGlobalActor('email', $id, 'drivers')],
            'password'       => 'sometimes|nullable|min:8',
            'gender'         => 'nullable|in:Male,Female',
            'license_number' => 'required|digits:6|unique:drivers,license_number,' . $id,
            'license_category' => 'required|in:public,cargo,automatic,motorcycle',
            'license_stage' => 'required|integer|min:1|max:3',

            'assigned_car_id' => 'required|exists:cars,id',
            'phone_numbers'  => 'required|array|min:1',
            'phone_numbers.*' => ['required', 'regex:/^\+251\s(9|7)\d{8}$/', 'distinct', new UniqueGlobalActor('phone_numbers', $id, 'drivers')],
            'profile_photo'  => 'nullable|image|max:2048',
        ]);

        $data = [
            'name'           => $request->name,
            'email'          => $request->email,
            'gender'         => $request->gender,
            'phone_numbers'  => $phones,
            'license_number' => $request->license_number,
            'license_category' => $request->license_category,
            'license_stage' => $request->license_stage,
        ];

        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        if ($request->hasFile('profile_photo')) {
            if ($driver->profile_photo) {
                \App\Support\ProfilePhoto::delete($driver->profile_photo);
            }
            $data['profile_photo'] = \App\Support\ProfilePhoto::store($request->file('profile_photo'), 'drivers');
        }

        $driver->update($data);

        // Handle Car Assignment Update
        $newCarId = $request->input('assigned_car_id');
        $oldCarId = $driver->assigned_car_id; // Check fresh or original? Original is safe if we haven't updated yet.
        // Wait, $driver->update($data) updates the driver model instance? Yes.
        // But we didn't put assigned_car_id in $data yet for update() call below? 
        // Need to add it to $data or handle separate. Let's add to data after logic.
        
        // Actually best to handle logic *before* update or use DB transaction.
        // Let's do it cleanly:
        
        if ($newCarId != $oldCarId) {
             // 1. Release old car
             if ($oldCarId) {
                 \App\Models\Car::where('id', $oldCarId)->update(['is_available' => true]);
             }
             // 2. Occupy new car
             if ($newCarId) {
                 \App\Models\Car::where('id', $newCarId)->update(['is_available' => false]);
                 $driver->assigned_car_id = $newCarId;
             } else {
                 $driver->assigned_car_id = null;
             }
             $driver->save(); // Save the car change
        }

        return redirect()->route('vehicle_manager.driver.index')->with('success', 'Driver updated successfully.');
    }

    public function destroy($id)
    {
        $driver = Driver::findOrFail($id);
        if ($driver->assigned_car_id) {
            \App\Models\Car::where('id', $driver->assigned_car_id)->update(['is_available' => true]);
        }
        $driver->delete();
        return back()->with('success', 'Driver deleted successfully.');
    }
}
