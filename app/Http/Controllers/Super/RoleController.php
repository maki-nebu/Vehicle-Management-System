<?php

namespace App\Http\Controllers\Super;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Illuminate\Support\Facades\Auth;

class RoleController extends Controller
{
    public function index(Request $request)
    {
        $query = Role::where('guard_name', 'super_admin');

        if ($request->has('search') && $request->search) {
            $search = $request->search;
            $query->where('name', 'like', "%{$search}%");
        }

        $roles = $query->paginate(10)->appends($request->except('page'));
        return view('super_admin.roles.index', compact('roles'));
    }

    public function create()
    {
        $permissions = Permission::where('guard_name', 'super_admin')->get();
        // Fallback: If no super_admin specific permissions exist, we might need to seed them or show generic ones.
        // For now, let's assume we show all or just basic ones.
        // Or we can group them if we had them.
        $groupedPermissions = $this->groupPermissions($permissions);
        return view('super_admin.roles.create', compact('groupedPermissions'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|unique:roles,name,NULL,id,guard_name,super_admin',
            'permissions' => 'required|array',
        ]);

        $role = Role::create(['name' => $request->name, 'guard_name' => 'super_admin']);
        $role->syncPermissions($request->permissions);

        return redirect()->route('super_admin.roles.index')->with('success', 'Role created successfully.');
    }

    public function edit(Role $role)
    {
        if ($role->name === 'Super Admin') {
            return redirect()->route('super_admin.roles.index')->with('error', 'The Main Super Admin role cannot be edited.');
        }

        $permissions = Permission::where('guard_name', 'super_admin')->get();
        $rolePermissions = $role->permissions->pluck('id')->toArray();
        $groupedPermissions = $this->groupPermissions($permissions);

        return view('super_admin.roles.edit', compact('role', 'groupedPermissions', 'rolePermissions'));
    }

    private function groupPermissions($permissions)
    {
        // Define Super Admin specific permission groups
        $groups = [
            'Admin Management' => ['manage_admins', 'view_admins', 'create_admins', 'edit_admins', 'delete_admins'],
            'System' => ['manage_settings', 'view_reports', 'manage_logs', 'manage_access_control'],
            'Content' => ['manage_complaints', 'view_complaints', 'reply_complaints'],
        ];

        $grouped = [];
        foreach ($groups as $groupName => $permissionNames) {
            $grouped[$groupName] = $permissions->filter(function($p) use ($permissionNames) {
                return in_array($p->name, $permissionNames);
            });
        }

        // Add any remaining permissions to 'Other'
        $assignedIds = collect($grouped)->flatten()->pluck('id')->toArray();
        $others = $permissions->filter(function($p) use ($assignedIds) {
            return !in_array($p->id, $assignedIds);
        });

        if ($others->count() > 0) {
            $grouped['Other'] = $others;
        }

        return $grouped;
    }

    public function update(Request $request, Role $role)
    {
        if ($role->name === 'Super Admin') {
            return redirect()->route('super_admin.roles.index')->with('error', 'The Main Super Admin role cannot be edited.');
        }

        $request->validate([
            'name' => 'required|unique:roles,name,' . $role->id . ',id,guard_name,super_admin',
            'permissions' => 'required|array',
        ]);

        $role->update(['name' => $request->name]);
        $role->syncPermissions($request->permissions);

        return redirect()->route('super_admin.roles.index')->with('success', 'Role updated successfully.');
    }

    public function destroy(Role $role)
    {
        if ($role->name === 'Super Admin') {
            return redirect()->route('super_admin.roles.index')->with('error', 'The Main Super Admin role cannot be deleted.');
        }

        $role->delete();
        return redirect()->route('super_admin.roles.index')->with('success', 'Role deleted successfully.');
    }
}
