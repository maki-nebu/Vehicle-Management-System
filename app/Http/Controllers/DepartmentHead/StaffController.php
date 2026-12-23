<?php

namespace App\Http\Controllers\DepartmentHead;

use App\Http\Controllers\Controller;
use App\Models\DepartmentHead;
use App\Rules\UniqueGlobalActor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Spatie\Permission\Models\Role;

class StaffController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:manage_staff,department_head');
    }

    /**

     * Display a listing of the resource.
     */
    public function index()
    {
        $user = Auth::guard('department_head')->user();
        
        // Fetch other department heads in the same company and department
        $staff = DepartmentHead::where('company_name', $user->company_name)
                               ->where('department', $user->department)
                               ->where('id', '!=', $user->id)
                               ->paginate(10);

        return view('department_head.staff.index', compact('staff'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $user = Auth::guard('department_head')->user();
        $companyName = $user->company_name;
        $department = $user->department;
        $roles = Role::where('guard_name', 'department_head')->get();
        return view('department_head.staff.create', compact('companyName', 'department', 'roles'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => ['required', 'email', new UniqueGlobalActor('email')],
            'password' => 'required|string|min:6|confirmed',
            'phone' => ['nullable', 'string', 'max:20', new UniqueGlobalActor('phone')],
            'address' => 'nullable|string|max:255',
            'profile_photo' => 'nullable|file|max:5120',
            'role_id' => 'required|exists:roles,id',
        ]);

        $user = Auth::guard('department_head')->user();

        $data = $request->except(['profile_photo', 'password_confirmation', 'role_id']);
        $data['password'] = Hash::make($request->password);
        $data['company_name'] = $user->company_name;
        $data['department'] = $user->department;

        if ($request->hasFile('profile_photo')) {
            $path = \App\Support\ProfilePhoto::store($request->file('profile_photo'), 'profile_photos');
            $data['profile_photo'] = $path;
        }

        $staff = DepartmentHead::create($data);

        $role = Role::findById($request->role_id, 'department_head');
        $staff->assignRole($role);

        $notice = \App\Services\AccountNotifier::registered(
            $request->email,
            $request->name,
            $request->password,
            'Department Staff',
            $data['company_name'] ?? null
        );

        return redirect()->route('department.staff.index')->with('success', 'Staff member (Delegate) registered successfully.' . $notice);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $staff = DepartmentHead::findOrFail($id);
        $user = Auth::guard('department_head')->user();

        // Check if the staff belongs to the same department/company
        if ($staff->company_name !== $user->company_name || $staff->department !== $user->department || $staff->id === $user->id) {
            abort(403, 'Unauthorized action.');
        }

        $roles = Role::where('guard_name', 'department_head')->get();
        $staffRoleId = $staff->roles->first() ? $staff->roles->first()->id : null;
        
        return view('department_head.staff.edit', compact('staff', 'roles', 'staffRoleId'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $staff = DepartmentHead::findOrFail($id);
        $user = Auth::guard('department_head')->user();

        if ($staff->company_name !== $user->company_name || $staff->department !== $user->department || $staff->id === $user->id) {
            abort(403, 'Unauthorized action.');
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => ['required', 'email', new UniqueGlobalActor('email', $staff->id, 'department_head')],
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string|max:255',
            'profile_photo' => 'nullable|file|max:5120',
            'role_id' => 'required|exists:roles,id',
        ]);

        $data = $request->except(['password', 'password_confirmation', 'profile_photo', 'role_id']);

        if ($request->filled('password')) {
            $request->validate([
                'password' => 'string|min:6|confirmed',
            ]);
            $data['password'] = Hash::make($request->password);
        }

        if ($request->hasFile('profile_photo')) {
            if ($staff->profile_photo) {
                \App\Support\ProfilePhoto::delete($staff->profile_photo);
            }
            $path = \App\Support\ProfilePhoto::store($request->file('profile_photo'), 'profile_photos');
            $data['profile_photo'] = $path;
        }

        $staff->update($data);

        $role = Role::findById($request->role_id, 'department_head');
        $staff->syncRoles([$role]);

        return redirect()->route('department.staff.index')->with('success', 'Staff member updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $staff = DepartmentHead::findOrFail($id);
        $user = Auth::guard('department_head')->user();

        if ($staff->company_name !== $user->company_name || $staff->department !== $user->department || $staff->id === $user->id) {
            abort(403, 'Unauthorized action.');
        }

        if ($staff->profile_photo) {
            \App\Support\ProfilePhoto::delete($staff->profile_photo);
        }
        $staff->delete();

        return redirect()->route('department.staff.index')->with('success', 'Staff member deleted successfully.');
    }
}
