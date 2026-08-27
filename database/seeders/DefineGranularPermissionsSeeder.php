<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class DefineGranularPermissionsSeeder extends Seeder
{
    public function run()
    {
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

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
            'trip_status' => ['view']
        ];

        foreach ($modules as $module => $actions) {
            foreach ($actions as $action) {
                Permission::firstOrCreate([
                    'name' => $module . '_' . $action,
                    'guard_name' => 'admin'
                ]);
            }
        }

        // Assign all to Primary Admin
        $primaryAdmin = Role::where('name', 'Primary Admin')->where('guard_name', 'admin')->first();
        if ($primaryAdmin) {
            $allPerms = Permission::where('guard_name', 'admin')->get();
            $primaryAdmin->syncPermissions($allPerms);
        }

        $this->command->info('Granular permissions defined and assigned to Primary Admin.');
    }
}
