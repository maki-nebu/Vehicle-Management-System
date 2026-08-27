<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use App\Models\Admin;

class EnsureAdminRoleSeeder extends Seeder
{
    public function run()
    {
        // Clear cached permissions to ensure we get fresh data
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // 1. Create Role for 'admin' guard
        $role = Role::firstOrCreate(['name' => 'admin', 'guard_name' => 'admin']);

        // 2. Define Permissions required for the Admin Sidebar
        $permissions = [
            'manage_directors',
            'manage_department_heads',
            'manage_departments',
            'manage_vehicle_managers',
            'manage_settings',
            'manage_roles',
            'manage_staff'
        ];

        // 3. Create and Assign Permissions
        foreach ($permissions as $permName) {
            $permission = Permission::firstOrCreate(['name' => $permName, 'guard_name' => 'admin']);
            // Assign permission to role if not already assigned
            if (!$role->hasPermissionTo($permission)) {
                $role->givePermissionTo($permission);
            }
        }

        $this->command->info("Permissions synced to 'admin' role.");

        // 4. Assign Role to Existing Admins (Fix for current users)
        $admins = Admin::all();
        foreach ($admins as $admin) {
            // Assign role if not already assigned
            if (!$admin->hasRole('admin')) {
                $admin->assignRole($role);
                $this->command->info("Assigned 'admin' role to user: {$admin->name} ({$admin->email})");
            }
        }
    }
}
