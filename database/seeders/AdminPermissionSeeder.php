<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class AdminPermissionSeeder extends Seeder
{
    public function run(): void
    {
        // Reset cached roles and permissions
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        // Create permissions for the 'admin' guard
        $permissions = [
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

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(
                ['name' => $permission, 'guard_name' => 'admin']
            );
        }

        // Create Primary Admin role and assign all permissions
        $role = Role::firstOrCreate(['name' => 'Primary Admin', 'guard_name' => 'admin']);
        $role->syncPermissions($permissions);

        // Assign Primary Admin role to all existing admins
        foreach (\App\Models\Admin::all() as $admin) {
            if (!$admin->hasRole('Primary Admin')) {
                $admin->assignRole($role);
            }
        }
    }
}
