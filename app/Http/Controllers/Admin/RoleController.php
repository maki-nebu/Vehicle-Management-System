<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Illuminate\Support\Facades\Auth;

class RoleController extends Controller
{
    public function index(Request $request)
    {
        $query = Role::where('guard_name', 'admin');

        // Search functionality
        if ($request->has('search') && $request->search) {
            $search = $request->search;
            $query->where('name', 'like', "%{$search}%");
        }

        $roles = $query->paginate(10)->appends($request->except('page'));
        return view('admin.roles.index', compact('roles'));
    }

    public function create()
    {
        $permissions = Permission::where('guard_name', 'admin')->get();
        $groupedPermissions = $this->groupPermissions($permissions);
        return view('admin.roles.create', compact('groupedPermissions'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|unique:roles,name,NULL,id,guard_name,admin',
            'permissions' => 'required|array',
        ]);

        $role = Role::create(['name' => $request->name, 'guard_name' => 'admin']);
        $role->syncPermissions($request->permissions);

        return redirect()->route('admin.roles.index')->with('success', 'Role created successfully.');
    }

    public function edit(Role $role)
    {
        if ($role->name === 'Primary Admin') {
            return redirect()->route('admin.roles.index')->with('error', 'The Primary Admin role cannot be edited.');
        }

        $permissions = Permission::where('guard_name', 'admin')->get();
        $rolePermissions = $role->permissions->pluck('id')->toArray();
        $groupedPermissions = $this->groupPermissions($permissions);

        return view('admin.roles.edit', compact('role', 'groupedPermissions', 'rolePermissions'));
    }

    /**
     * Helper to group permissions for Admin
     */
    private function groupPermissions($permissions)
    {
        $map = [
            'User & Access' => [
                'Directors'           => 'directors_',
                'Department Heads'    => 'department_heads_',
                'Departments'         => 'departments_',
                'Vehicle Managers'    => 'vehicle_managers_',
                'Staff'               => 'staff_',
                'Roles'               => 'roles_',
                'Drivers'             => 'drivers_',
                'Employees'           => 'employees_',
                'Fuel Actors'         => 'fuel_actors_',
            ],
            'Operations' => [
                'Fuel Requests'       => 'fuel_requests_',
                'Vehicle Requests'    => 'vehicle_requests_',
                'Complaints'          => 'complaints_',
                'Fuel Cards'          => 'fuel_cards_',
                'Trip Monitoring'     => 'trip_status_',
            ],
            'System & Reports' => [
                'Cars'                => 'cars_',
                'Reports'             => 'reports_',
                'Settings'            => 'settings_',
            ],
        ];

        $grouped = [];
        $assignedIds = [];

        foreach ($map as $category => $modules) {
            foreach ($modules as $moduleName => $prefix) {
                $modulePermissions = $permissions->filter(function($p) use ($prefix) {
                    return str_starts_with($p->name, $prefix);
                });

                if ($modulePermissions->count() > 0) {
                    $grouped[$category][$moduleName] = $modulePermissions;
                    $assignedIds = array_merge($assignedIds, $modulePermissions->pluck('id')->toArray());
                }
            }
        }

        // Add any remaining permissions to 'Other'
        $others = $permissions->filter(function($p) use ($assignedIds) {
            return !in_array($p->id, $assignedIds);
        });

        if ($others->count() > 0) {
            $grouped['Other']['Misc'] = $others;
        }

        return $grouped;
    }

    public function update(Request $request, Role $role)
    {
        if ($role->name === 'Primary Admin') {
            return redirect()->route('admin.roles.index')->with('error', 'The Primary Admin role cannot be edited.');
        }

        $request->validate([
            'name' => 'required|unique:roles,name,' . $role->id . ',id,guard_name,admin',
            'permissions' => 'required|array',
        ]);

        $role->update(['name' => $request->name]);
        $role->syncPermissions($request->permissions);

        return redirect()->route('admin.roles.index')->with('success', 'Role updated successfully.');
    }

    public function destroy(Role $role)
    {
        if ($role->name === 'Primary Admin') {
            return redirect()->route('admin.roles.index')->with('error', 'The Primary Admin role cannot be deleted.');
        }

        $role->delete();
        return redirect()->route('admin.roles.index')->with('success', 'Role deleted successfully.');
    }
}
