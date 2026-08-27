<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class DepartmentHeadPermissionSeeder extends Seeder
{
    public function run(): void
    {
        // Reset cached roles and permissions
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        // Create permissions for the 'department_head' guard
        $permissions = [
            'approve_requests',
            'reject_requests',
            'view_all_requests',
            'view_department_complaints',
            'manage_department_complaints',
            'reply_to_complaints',
            'manage_employee_roles',
            'manage_employees',
            'manage_staff',
            'view_department_dashboard',
            'view_department_reports',
            'create_vehicle_req',
            'view_available_cars',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(
                ['name' => $permission, 'guard_name' => 'department_head']
            );
        }

        // Create Primary Department Head role and assign all permissions
        $role = Role::firstOrCreate(['name' => 'Primary Department Head', 'guard_name' => 'department_head']);
        $role->syncPermissions($permissions);

        // Assign Primary Department Head role to all existing department heads who don't have a role yet
        // OR to all existing department heads to ensure they have the primary role if they are the main head.
        // NOTE: In this system, it seems the main head is created by the Admin.
        foreach (\App\Models\DepartmentHead::all() as $head) {
            if ($head->roles->isEmpty()) {
                $head->assignRole($role);
            }
        }
    }
}
