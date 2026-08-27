<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\VehicleManager;
use Illuminate\Support\Facades\Hash;

class VehicleManagerSeeder extends Seeder
{
    public function run()
    {
        // 1. Create Permissions
        $permissions = [
            'manage_drivers',
            'manage_cars',
            'manage_fuel_actors',
            'manage_fuel_requests',
            'manage_vehicle_requests',
            'view_trip_status',
            'view_reports',
            'manage_fuel_cards',
        ];

        foreach ($permissions as $perm) {
            \Spatie\Permission\Models\Permission::firstOrCreate(['name' => $perm, 'guard_name' => 'vehicle_manager']);
            // Ensure they exist for admin guard as well to prevent specific middleware issues if checked there
            \Spatie\Permission\Models\Permission::firstOrCreate(['name' => $perm, 'guard_name' => 'admin']);
        }

        // 2. Create Role
        $role = \Spatie\Permission\Models\Role::firstOrCreate([
            'name' => 'Vehicle Manager',
            'guard_name' => 'vehicle_manager'
        ]);

        $role->syncPermissions($permissions);

        // 3. Create User
        $user = VehicleManager::updateOrCreate(
            ['email' => 'vehicle@manager.com'],
            [
                'name' => 'Default Vehicle Manager',
                'password' => Hash::make('password'),
                'company_name' => 'ITDSE', // Example company
                'status' => 'active',
                'gender' => 'Male',
                'phone_numbers' => ['+251 911223344']
            ]
        );

        // 4. Assign Role
        $user->assignRole($role);
    }
}
