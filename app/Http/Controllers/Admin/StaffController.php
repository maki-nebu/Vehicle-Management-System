<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Admin;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use App\Rules\UniqueGlobalActor;

class StaffController extends Controller
{
    public function index(Request $request)
    {
        $admin = Auth::guard('admin')->user();
        $query = Admin::where('company_name', $admin->company_name)
                      ->where('id', '!=', $admin->id)
                      ->latest();

        // Name filter
        if ($request->has('name') && $request->name) {
            $query->where('name', 'like', "%{$request->name}%");
        }

        // Email filter
        if ($request->has('email') && $request->email) {
            $query->where('email', 'like', "%{$request->email}%");
        }

        // Role filter
        if ($request->has('role') && $request->role) {
            $query->whereHas('roles', function($q) use ($request) {
                $q->where('id', $request->role);
            });
        }

        $staff = $query->paginate(10)->appends($request->except('page'));
        $roles = Role::where('guard_name', 'admin')->get();
                      
        return view('admin.staff.index', compact('staff', 'roles'));
    }

    public function create()
    {
        $roles = Role::where('guard_name', 'admin')->get();
        return view('admin.staff.create', compact('roles'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => ['required', 'email', new UniqueGlobalActor('email')],
            'password' => 'required|min:8|confirmed',
            'role_id' => 'required|exists:roles,id',
        ]);

        $admin = Auth::guard('admin')->user();

        $staff = Admin::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'company_name' => $admin->company_name,
        ]);

        $role = Role::findById($request->role_id, 'admin');
        $staff->assignRole($role);

        $notice = \App\Services\AccountNotifier::registered(
            $request->email,
            $request->name,
            $request->password,
            'Admin Staff',
            $admin->company_name
        );

        return redirect()->route('admin.staff.index')->with('success', 'Staff member added successfully.' . $notice);
    }

    public function edit(Admin $staff)
    {
        $admin = Auth::guard('admin')->user();
        if ($staff->company_name !== $admin->company_name || $staff->id === $admin->id) {
            abort(403);
        }

        $roles = Role::where('guard_name', 'admin')->get();
        $staffRoleId = $staff->roles->first() ? $staff->roles->first()->id : null;

        return view('admin.staff.edit', compact('staff', 'roles', 'staffRoleId'));
    }

    public function update(Request $request, Admin $staff)
    {
        $admin = Auth::guard('admin')->user();
        if ($staff->company_name !== $admin->company_name || $staff->id === $admin->id) {
            abort(403);
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => ['required', 'email', new UniqueGlobalActor('email', $staff->id, 'admins')],
            'role_id' => 'required|exists:roles,id',
        ]);

        $data = [
            'name' => $request->name,
            'email' => $request->email,
        ];

        if ($request->filled('password')) {
            $request->validate([
                'password' => 'min:8|confirmed',
            ]);
            $data['password'] = Hash::make($request->password);
        }

        $staff->update($data);

        $role = Role::findById($request->role_id, 'admin');
        $staff->syncRoles([$role]);

        return redirect()->route('admin.staff.index')->with('success', 'Staff member updated successfully.');
    }

    public function destroy(Admin $staff)
    {
        $admin = Auth::guard('admin')->user();
        if ($staff->company_name !== $admin->company_name || $staff->id === $admin->id) {
            abort(403);
        }

        $staff->delete();
        return redirect()->route('admin.staff.index')->with('success', 'Staff member deleted successfully.');
    }
}
