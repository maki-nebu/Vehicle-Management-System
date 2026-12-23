<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\VehicleManager;
use App\Rules\UniqueGlobalActor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class VehicleManagerController extends Controller
{
    public function __construct()
    {
        $this->middleware(['permission:manage_vehicle_managers', 'auth:admin']);
    }

    public function index(Request $request)
    {
        $query = VehicleManager::where('company_name', Auth::guard('admin')->user()->company_name)->latest();

        if ($request->filled('name')) {
            $query->where('name', 'like', '%' . $request->name . '%');
        }

        if ($request->filled('email')) {
            $query->where('email', 'like', '%' . $request->email . '%');
        }

        if ($request->filled('phone')) {
            $query->whereJsonContains('phone_numbers', $request->phone);
        }

        if ($request->filled('start_date')) {
            $query->whereDate('created_at', '>=', $request->start_date);
        }

        if ($request->filled('end_date')) {
            $query->whereDate('created_at', '<=', $request->end_date);
        }

        $actors = $query->paginate(10)->withQueryString();

        return view('admin.vehicle_manager.index', compact('actors'));
    }

    public function create()
    {
        return view('admin.vehicle_manager.create');
    }

    public function store(Request $request)
    {
        $phones = $this->buildPhoneNumbers($request);

        $request->merge(['phone_numbers' => $phones]);

        $request->validate([
            'name'            => ['required', 'string', 'max:255', 'regex:/^[a-zA-Z\s\/\.]+$/'],
            'email'           => ['required', 'email', new UniqueGlobalActor('email')],
            'password'        => ['required', 'string', 'min:8'],
            'gender'          => ['required', 'in:Male,Female'],
            'phone_numbers'   => ['required', 'array', 'min:1'],
            'phone_numbers.*'=> ['required', 'regex:/^\+251\s(9|7)\d{8}$/', 'distinct', new UniqueGlobalActor('phone_numbers')],
            'profile_photo'   => ['nullable', 'image', 'max:2048'],
        ]);

        $data = [
            'name'          => $request->name,
            'email'         => $request->email,
            'password'      => Hash::make($request->password),
            'gender'        => $request->gender,
            'phone_numbers' => $phones,
            'company_name'  => Auth::guard('admin')->user()->company_name,
            'status'        => 'active',
        ];

        if ($request->hasFile('profile_photo')) {
            $data['profile_photo'] = \App\Support\ProfilePhoto::store($request->file('profile_photo'), 'vehicle_managers');
        }

        $manager = VehicleManager::create($data);
        
        // Assign the default role for Vehicle Manager
        $manager->assignRole('Vehicle Manager');

        $notice = \App\Services\AccountNotifier::registered(
            $request->email,
            $request->name,
            $request->password,
            'Vehicle Manager',
            $data['company_name'] ?? null
        );

        return redirect()
            ->route('admin.vehicle_manager.index')
            ->with('success', 'Vehicle Manager added successfully.' . $notice);
    }

    public function edit($id)
    {
        $actor = VehicleManager::findOrFail($id);
        return view('admin.vehicle_manager.edit', compact('actor'));
    }

    public function update(Request $request, $id)
    {
        $actor = VehicleManager::findOrFail($id);

        $phones = $this->buildPhoneNumbers($request);
        $request->merge(['phone_numbers' => $phones]);

        $request->validate([
            'name'            => ['required', 'string', 'max:255', 'regex:/^[a-zA-Z\s\/\.]+$/'],
            'email'           => ['required', 'email', new UniqueGlobalActor('email', $id, 'vehicle_managers')],
            'password'        => ['nullable', 'min:8'],
            'gender'          => ['required', 'in:Male,Female'],
            'phone_numbers'   => ['required', 'array', 'min:1'],
            'phone_numbers.*'=> ['required', 'regex:/^\+251\s(9|7)\d{8}$/', 'distinct', new UniqueGlobalActor('phone_numbers', $id, 'vehicle_managers')],
            'profile_photo'   => ['nullable', 'image', 'max:2048'],
        ]);

        $data = [
            'name'          => $request->name,
            'email'         => $request->email,
            'gender'        => $request->gender,
            'phone_numbers' => $phones,
        ];

        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        if ($request->hasFile('profile_photo')) {
            \App\Support\ProfilePhoto::delete($actor->profile_photo);

            $data['profile_photo'] = \App\Support\ProfilePhoto::store($request->file('profile_photo'), 'vehicle_managers');
        }

        $actor->update($data);

        return redirect()
            ->route('admin.vehicle_manager.index')
            ->with('success', 'Vehicle Manager updated successfully.');
    }

    public function destroy($id)
    {
        $actor = VehicleManager::findOrFail($id);

        if ($actor->profile_photo && Storage::disk('public')->exists($actor->profile_photo)) {
            \App\Support\ProfilePhoto::delete($actor->profile_photo);
        }

        $actor->delete();

        return back()->with('success', 'Vehicle Manager deleted successfully.');
    }

    /**
     * Build Ethiopian phone numbers safely
     */
    private function buildPhoneNumbers(Request $request): array
    {
        $phones = [];

        if ($request->has('phone_digits')) {
            foreach ($request->phone_digits as $key => $digit) {
                if (!$digit) {
                    continue;
                }

                $prefix = $request->phone_prefix[$key] ?? '9';
                $phones[] = '+251 ' . $prefix . $digit;
            }
        }

        return $phones;
    }
}
