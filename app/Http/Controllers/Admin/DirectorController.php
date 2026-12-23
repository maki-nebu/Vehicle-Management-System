<?php 
namespace App\Http\Controllers\Admin;
use App\Models\Log;
use Carbon\Carbon;
use App\Http\Controllers\Controller;
use App\Models\Director;
use App\Rules\UniqueGlobalActor;
use Illuminate\Http\Request;


use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use App\Models\Car;
use App\Models\Driver;
use Illuminate\Support\Facades\Storage;

class DirectorController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:manage_directors,admin');
    }

    public function index(Request $request) {
        $query = Director::where('company_name', Auth::guard('admin')->user()->company_name)->latest();

        // Column-specific filters
        if ($request->has('name') && $request->name) {
            $query->where('director_name', 'like', "%{$request->name}%");
        }

        if ($request->has('position') && $request->position) {
            $query->where('director_work', 'like', "%{$request->position}%");
        }

        if ($request->has('email') && $request->email) {
            $query->where('email', 'like', "%{$request->email}%");
        }

        if ($request->has('phone') && $request->phone) {
            $query->whereJsonContains('phone_numbers', $request->phone);
        }

        // Date filters
        if ($request->has('start_date') && $request->start_date) {
            $query->whereDate('created_at', '>=', $request->start_date);
        }
        if ($request->has('end_date') && $request->end_date) {
            $query->whereDate('created_at', '<=', $request->end_date);
        }

        // Status filter
        if ($request->has('status')) {
            if ($request->status == 'assigned') {
                $query->whereNotNull('plate_number')->where('plate_number', '!=', '');
            } elseif ($request->status == 'not_assigned') {
                $query->where(function($q) {
                    $q->whereNull('plate_number')->orWhere('plate_number', '');
                });
            }
        }

        $directors = $query->paginate(10)->appends($request->except('page'));
        
        // Transform the collection to include full car and driver objects
        // We do this by iterating through the items, but paginate returns a LengthAwarePaginator.
        // We can modify the items inside the paginator closure if needed, or better yet,
        // since we are in blade, we can do it row by row, OR, cleaner:
        // Let's attach them to the paginator's collection.
        
        $directors->getCollection()->transform(function ($director) {
            $director->assigned_car = null;
            $director->assigned_driver = null;

            if ($director->plate_number) {
                // Find car by plate number
                $director->assigned_car = Car::where('plate_number', $director->plate_number)->first();
            }

            if ($director->driver_name) {
                // Find driver by name (This assumes name uniqueness which is fragile but requested flow)
                // Ideally we should have stored driver_id.
                // We will try to find by name. The drivers table column is 'name' based on migration.
                $director->assigned_driver = Driver::where('name', $director->driver_name)->first();
            }
            return $director;
        });

        return view('admin.director.index', [
            'directors' => $directors,
            'availableCars' => Car::where('is_available', true)->get(),
            'drivers' => Driver::all()
        ]);
    }

    public function create() {
        return view('admin.director.create');
    }

    public function store(Request $request) {
        try {
            // Construct phone numbers from inputs
            $phones = [];
            if ($request->has('phone_digits')) {
                foreach ($request->phone_digits as $key => $digit) {
                    $prefix = $request->phone_prefix[$key] ?? '9'; 
                    $phones[] = '+251 ' . $prefix . $digit;
                }
            }
            $request->merge(['phone_numbers' => $phones]);

            $request->validate([
                'director_name' => ['required', 'regex:/^[a-zA-Z\s\/\.]+$/'], 
                'director_work' => 'required|unique:directors,director_work',
                'email' => ['required', 'email', new UniqueGlobalActor('email')],
                'password' => 'required|min:8', 
                'gender' => 'required|in:Male,Female',
                'phone_numbers' => 'required|array|min:1',
                'phone_numbers.*' => ['required', 'regex:/^\+251\s(9|7)\d{8}$/', 'distinct', new UniqueGlobalActor('phone_numbers')], 
                'profile_photo' => 'nullable|image|max:2048',
            ], [
                'director_name.regex' => 'The name cannot contain numbers.',
                'phone_numbers.*.regex' => 'Phone numbers must be valid (+251 9... or +251 7... and 8 digits).',
                'phone_numbers.*.distinct' => 'Duplicate phone numbers are not allowed.',
            ]);

            $data = $request->except(['profile_photo', 'phone_prefix', 'phone_digits']);
            $data['password'] = \Illuminate\Support\Facades\Hash::make($request->password);
            $data['phone_numbers'] = $phones; 
            $data['company_name'] = Auth::user()->company_name ?? 'Default Company'; 

            if ($request->hasFile('profile_photo')) {
                $path = \App\Support\ProfilePhoto::store($request->file('profile_photo'), 'directors');
                $data['profile_photo'] = $path;
            }

            Director::create($data);

            $notice = \App\Services\AccountNotifier::registered(
                $request->email,
                $request->director_name,
                $request->password,
                'Director',
                $data['company_name'] ?? null
            );

            return redirect()->route('admin.director.index')->with('success', 'Director added successfully.' . $notice);
        } catch (\Illuminate\Validation\ValidationException $e) {
            throw $e;
        } catch (\Throwable $e) {
            Log::error("Error creating director: " . $e->getMessage());
            return back()->with('error', 'An unexpected error occurred while creating the director. Please check logs.')->withInput();
        }
    }

    public function show($id) {
        $director = Director::findOrFail($id);
        // view('admin.director.profile') does not exist yet
        return redirect()->route('admin.director.index'); 
    }

    public function edit($id) {
        $director = Director::findOrFail($id);
        
        // Get cars that are available OR currently assigned to THIS director
        // We check by plate_number because that's what we store on the director
        $currentPlate = $director->plate_number;
        
        $availableCars = Car::where('is_available', true);
        if ($currentPlate) {
            $availableCars->orWhere('plate_number', $currentPlate);
        }
        $availableCars = $availableCars->get();

        $drivers = Driver::all();

        return view('admin.director.edit', [
            'director' => $director,
            'availableCars' => $availableCars,
            'drivers' => $drivers
        ]);
    }

    public function update(Request $request, $id) {
        $director = Director::findOrFail($id);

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
            'director_name' => ['required', 'regex:/^[a-zA-Z\s\/\.]+$/'],
            'director_work' => 'required|unique:directors,director_work,' . $id,
            'email' => ['required', 'email', new UniqueGlobalActor('email', $id, 'directors')],
            'gender' => 'required|in:Male,Female',
            'phone_numbers' => 'required|array|min:1',
            'phone_numbers.*' => ['required', 'regex:/^\+251\s(9|7)\d{8}$/', 'distinct', new UniqueGlobalActor('phone_numbers', $id, 'directors')],
            'profile_photo' => 'nullable|image|max:2048',
            'car_id' => 'nullable|exists:cars,id',
            'driver_id' => 'nullable|exists:drivers,id',
        ]);



        $data = $request->except(['profile_photo', 'password', 'phone_prefix', 'phone_digits']);
        $data['phone_numbers'] = $phones;

        if ($request->filled('password')) {
            $data['password'] = \Illuminate\Support\Facades\Hash::make($request->password);
        }

        if ($request->hasFile('profile_photo')) {
            if ($director->profile_photo) {
                \App\Support\ProfilePhoto::delete($director->profile_photo);
            }
            $path = \App\Support\ProfilePhoto::store($request->file('profile_photo'), 'directors');
            $data['profile_photo'] = $path;
        }

        // --- Handle Car Assignment ---
        // Current assigned car
        $currentPlate = $director->plate_number;
        $newCarId = $request->input('car_id');

        if ($newCarId) {
            $newCar = Car::find($newCarId);
            // If the car has changed
            if (!$currentPlate || $newCar->plate_number !== $currentPlate) {
                // 1. Make old car available (if exists)
                if ($currentPlate) {
                    Car::where('plate_number', $currentPlate)->update(['is_available' => true]);
                }
                // 2. Make new car unavailable
                $newCar->update(['is_available' => false]);
                
                // 3. Update Director Data
                $data['car_name'] = $newCar->name;
                $data['plate_number'] = $newCar->plate_number;
                $data['car_type'] = $newCar->type;
            }
        } else {
            // User selected "No Car" (value is empty/null)
            if ($currentPlate) {
                // Make old car available
                Car::where('plate_number', $currentPlate)->update(['is_available' => true]);
                // Clear Director Data
                $data['car_name'] = null;
                $data['plate_number'] = null;
                $data['car_type'] = null;
            }
        }

        // --- Handle Driver Assignment ---
        $newDriverId = $request->input('driver_id');
        if ($newDriverId) {
            $driver = Driver::find($newDriverId);
            $data['driver_name'] = $driver->name; // Using 'name' column as per schema
        } else {
            $data['driver_name'] = null;
        }

        $director->update($data);

        return redirect()->route('admin.director.index')->with('success', 'Director updated successfully.');
    }

    public function destroy($id) {
        Director::destroy($id);
        return back()->with('success', 'Director deleted successfully.');
    }
    /**
     * Check if email exists in any other user table
     */
    public function checkUniqueness(Request $request)
    {
        $type = $request->input('type');
        $value = $request->value;
        $id = $request->id;

        if ($type === 'email') {
            $query = Director::where('email', $value);
            if ($id) {
                $query->where('id', '!=', $id);
            }
            if ($query->exists()) {
                return response()->json(['exists' => true, 'message' => 'This email is already taken.']);
            }
        } elseif ($type === 'work') {
            $query = Director::where('director_work', $value);
            if ($id) {
                $query->where('id', '!=', $id);
            }
            if ($query->exists()) {
                return response()->json(['exists' => true, 'message' => 'This work position is already occupied.']);
            }
        }
        
        return response()->json(['exists' => false]);
    }

    public function assignCar(Request $request, $id) {
        $request->validate([
            'car_id' => 'required|exists:cars,id',
            'driver_id' => 'nullable|exists:drivers,id'
        ]);

        $director = Director::findOrFail($id);
        $car = Car::findOrFail($request->car_id);

        // If director had a previous car, make it available again
        if ($director->plate_number) {
            $oldCar = Car::where('plate_number', $director->plate_number)->first();
            if ($oldCar) {
                $oldCar->update(['is_available' => true]);
            }
        }

        $driverName = null;
        if ($request->filled('driver_id')) {
            $driver = Driver::find($request->driver_id);
            $driverName = $driver->driver_name;
        }

        $director->update([
            'car_name' => $car->name,
            'plate_number' => $car->plate_number,
            'car_type' => $car->type,
            'driver_name' => $driverName
        ]);

        // Mark new car as unavailable
        $car->update(['is_available' => false]);

        return back()->with('success', 'Car assigned successfully.');
    }
}
