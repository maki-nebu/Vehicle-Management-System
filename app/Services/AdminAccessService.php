<?php

namespace App\Services;

use App\Models\Admin;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class AdminAccessService
{
    /**
     * Permissions used by the bureau admin sidebar and by admin controllers.
     */
    public static function permissionNames(): array
    {
        $modules = [
            'directors' => ['view', 'create', 'edit', 'delete'],
            'department_heads' => ['view', 'create', 'edit', 'delete'],
            'departments' => ['view', 'create', 'edit', 'delete'],
            'vehicle_managers' => ['view', 'create', 'edit', 'delete'],
            'staff' => ['view', 'create', 'edit', 'delete'],
            'roles' => ['view', 'create', 'edit', 'delete'],
            'drivers' => ['view', 'create', 'edit', 'delete'],
            'employees' => ['view', 'create', 'edit', 'delete'],
            'fuel_actors' => ['view', 'create', 'edit', 'delete'],
            'fuel_requests' => ['view', 'create', 'edit', 'delete'],
            'vehicle_requests' => ['view', 'create', 'edit', 'delete'],
            'complaints' => ['view', 'reply', 'delete'],
            'fuel_cards' => ['view', 'create', 'edit', 'delete'],
            'cars' => ['view', 'create', 'edit', 'delete'],
            'reports' => ['view'],
            'settings' => ['view', 'edit'],
            'trip_status' => ['view'],
        ];

        $names = [
            'manage_directors',
            'manage_department_heads',
            'manage_departments',
            'manage_drivers',
            'manage_employees',
            'manage_cars',
            'manage_fuel_actors',
            'manage_fuel_requests',
            'manage_vehicle_requests',
            'view_reports',
            'manage_settings',
            'manage_roles',
            'manage_staff',
            'view_trip_status',
            'manage_complaints',
            'manage_fuel_cards',
            'manage_vehicle_managers',
        ];

        foreach ($modules as $module => $actions) {
            foreach ($actions as $action) {
                $names[] = $module . '_' . $action;
            }
        }

        return array_values(array_unique($names));
    }

    public static function ensureFullAdminRole(): Role
    {
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        $permissions = collect();
        foreach (self::permissionNames() as $name) {
            $permissions->push(Permission::firstOrCreate([
                'name' => $name,
                'guard_name' => 'admin',
            ]));
        }

        $role = Role::firstOrCreate([
            'name' => 'Primary Admin',
            'guard_name' => 'admin',
        ]);

        $role->syncPermissions(Permission::where('guard_name', 'admin')->get());

        return $role;
    }

    public static function grantFullAccess(Admin $admin): void
    {
        $role = self::ensureFullAdminRole();
        if (!$admin->hasRole('Primary Admin')) {
            $admin->assignRole($role);
        }
        app(PermissionRegistrar::class)->forgetCachedPermissions();
    }
}
