<?php

namespace App\Http\Controllers\Super;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\SuperAdmin;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class StaffController extends Controller
{
    public function index(Request $request)
    {
        $query = SuperAdmin::query();

        // Hide current user ideally, or show all. Let's show all.
        // Maybe hide the main 'root' super admin if desired.

        if ($request->has('search') && $request->search) {
            $search = $request->search;
            $query->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
        }

        $staff = $query->latest()->paginate(10)->appends($request->except('page'));
        return view('super_admin.staff.index', compact('staff'));
    }

    public function create()
    {
        $roles = Role::where('guard_name', 'super_admin')->get();
        return view('super_admin.staff.create', compact('roles'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:super_admins',
            'password' => 'required|string|min:8|confirmed',
            'roles' => 'required|array',
        ]);

        $staff = SuperAdmin::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        $staff->assignRole($request->roles);

        $notice = \App\Services\AccountNotifier::registered(
            $request->email,
            $request->name,
            $request->password,
            'Super Admin Staff'
        );

        return redirect()->route('super_admin.staff.index')->with('success', 'Staff member created successfully.' . $notice);
    }

    public function edit($id)
    {
        $staff = SuperAdmin::findOrFail($id);
        $roles = Role::where('guard_name', 'super_admin')->get();
        $userRoles = $staff->roles->pluck('id')->toArray();

        return view('super_admin.staff.edit', compact('staff', 'roles', 'userRoles'));
    }

    public function update(Request $request, $id)
    {
        $staff = SuperAdmin::findOrFail($id);
        
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:super_admins,email,' . $id,
            'roles' => 'required|array',
        ]);

        $data = [
            'name' => $request->name,
            'email' => $request->email,
        ];

        if ($request->filled('password')) {
            $request->validate([
                'password' => 'confirmed|min:8',
            ]);
            $data['password'] = Hash::make($request->password);
        }

        $staff->update($data);
        $staff->syncRoles($request->roles);

        return redirect()->route('super_admin.staff.index')->with('success', 'Staff updated successfully.');
    }

    public function destroy($id)
    {
        if (Auth::guard('super_admin')->id() == $id) {
            return redirect()->route('super_admin.staff.index')->with('error', 'You cannot delete yourself.');
        }

        $staff = SuperAdmin::findOrFail($id);
        $staff->delete();

        return redirect()->route('super_admin.staff.index')->with('success', 'Staff deleted successfully.');
    }
}
