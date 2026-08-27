<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use App\Models\Admin;

class RefineAdminRolesSeeder extends Seeder
{
    public function run()
    {
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // 1. Primary Admin - Full Access (Ensuring permissions are correct)
        $primaryAdmin = Role::firstOrCreate(['name' => 'Primary Admin', 'guard_name' => 'admin']);
        $allPermissions = Permission::where('guard_name', 'admin')->get();
        $primaryAdmin->syncPermissions($allPermissions);

        // 2. Fleet Operations Manager
        // Focus: Daily operations of the fleet (Fuel, Requests, Complaints)
        $opsManager = Role::updateOrCreate(
            ['name' => 'admin', 'guard_name' => 'admin'],
            ['name' => 'Fleet Operations Manager']
        );
        $opsPermissions = [
            'manage_fuel_requests',
            'manage_vehicle_requests',
            'manage_complaints',
            'manage_fuel_cards',
            'view_trip_status',
            'view_reports',
            'manage_cars'
        ];
        $opsManager->syncPermissions($opsPermissions);

        // 3. Personnel & Access Manager
        // Focus: Managing people, their access, and organizational structure
        $personnelManager = Role::updateOrCreate(
            ['name' => 'Managing Director', 'guard_name' => 'admin'],
            ['name' => 'Personnel & Access Manager']
        );
        
        // Handle the typo role if it still exists
        $typoRole = Role::where('name', 'mannage director')->where('guard_name', 'admin')->first();
        if ($typoRole) {
            // Transfer users if any (optional, but safer)
            $users = Admin::role('mannage director')->get();
            foreach($users as $user) {
                $user->assignRole('Personnel & Access Manager');
                $user->removeRole('mannage director');
            }
            $typoRole->delete();
        }

        $personnelPermissions = [
            'manage_directors',
            'manage_department_heads',
            'manage_departments',
            'manage_vehicle_managers',
            'manage_staff',
            'manage_drivers',
            'manage_employees',
            'manage_fuel_actors',
            'manage_roles',
            'manage_settings'
        ];
        $personnelManager->syncPermissions($personnelPermissions);

        // 4. Fleet Analyst (New role for reporting)
        $analyst = Role::firstOrCreate(['name' => 'Fleet Analyst', 'guard_name' => 'admin']);
        $analyst->syncPermissions(['view_reports', 'view_trip_status']);

        $this->command->info('Admin roles have been refined and professionalized.');
    }
}
