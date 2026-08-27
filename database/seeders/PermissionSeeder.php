<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\PermissionRegistrar;

class PermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $permissions = [
            'gallerycategory_access',
            'gallerycategory_create',
            'gallerycategory_show',
            'gallerycategory_edit',
            'gallerycategory_delete',
            'role_create',
            'role_edit',
            'role_show',
            'role_delete',
            'role_access',
            'user_create',
            'user_edit',
            'user_show',
            'user_delete',
            'user_access',
            'dashboard_access',
            'banner_create',
            'banner_edit',
            'banner_show',
            'banner_delete',
            'banner_access',
            'blog_create',
            'blog_edit',
            'blog_show',
            'blog_delete',
            'blog_access',
            'blogcategory_access',
            'blogcategory_create',
            'blogcategory_show',
            'blogcategory_edit',
            'blogcategory_delete',
            'contact_create',
            'contact_edit',
            'contact_show',
            'contact_delete',
            'contact_access',
            'sector_create',
            'sector_edit',
            'sector_show',
            'sector_delete',
            'sector_access',
            'directorate_access',
            'directorate_create',
            'directorate_show',
            'directorate_edit',
            'directorate_delete',
            'event_access',
            'event_create',
            'event_show',
            'event_edit',
            'event_delete',
            'eventcategory_access',
            'eventcategory_create',
            'eventcategory_show',
            'eventcategory_edit',
            'eventcategory_delete',
            'faq_access',
            'faq_create',
            'faq_show',
            'faq_edit',
            'faq_delete',
            'gallery_access',
            'gallery_create',
            'gallery_show',
            'gallery_edit',
            'gallery_delete',
            'setting_access',
            'setting_create',
            'setting_show',
            'setting_edit',
            'setting_delete',
            'history_access',
            'history_create',
            'history_show',
            'history_edit',
            'history_delete',
            'log_access',
            'log_create',
            'log_show',
            'log_delete',
            'partner_access',
            'partner_create',
            'partner_show',
            'partner_edit',
            'partner_delete',
            'publication_access',
            'publication_create',
            'publication_show',
            'publication_edit',
            'publication_delete',
            'publicationcategory_access',
            'publicationcategory_create',
            'publicationcategory_show',
            'publicationcategory_edit',
            'publicationcategory_delete',
            'tender_access',
            'tender_create',
            'tender_show',
            'tender_edit',
            'tender_delete',
            'tendercategory_access',
            'tendercategory_create',
            'tendercategory_show',
            'tendercategory_edit',
            'tendercategory_delete',
            'service_access',
            'service_create',
            'service_show',
            'service_edit',
            'service_delete',
            'testimony_access',
            'testimony_create',
            'testimony_show',
            'testimony_edit',
            'testimony_delete',
            'user_access',
            'user_create',
            'user_show',
            'user_edit',
            'user_delete',
            'initiative_access',
            'initiative_create',
            'initiative_edit',
            'initiative_delete',


        ];

         

        foreach ($permissions as $permission) {
            // Check if the permission already exists for the 'web' guard
            if (!Permission::where('name', $permission)->where('guard_name', 'web')->exists()) {
                Permission::create([
                    'name' => $permission,
                    'guard_name' => 'web',
                ]);
            }
        }

        // gets all permissions via Gate::before rule; see AuthServiceProvider
        Role::firstOrCreate(['name' => 'Super Admin']);

        $user = Role::firstOrCreate(['name' => 'User']);

        foreach ($permissions as $permission) {
            // Check if the permission already exists for the 'web' guard before giving it to the role
            if (Permission::where('name', $permission)->where('guard_name', 'web')->exists()) {
                $user->givePermissionTo($permission);
            }
        }
        // Create the Super Admin role if it doesn't exist
        $superAdminRole = Role::firstOrCreate(['name' => 'Super Admin']);

        // Assign all permissions to the Super Admin role
        $superAdminRole->syncPermissions($permissions);
    }
}
