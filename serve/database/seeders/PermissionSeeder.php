<?php

namespace Modules\AccessControl\Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;

class PermissionSeeder extends Seeder
{
    public function run(): void
    {
        $permissions = [

            // Social Links
            'social-links.view',
            'social-links.create',
            'social-links.update',
            'social-links.delete',
            'social-links.toggle',

            // Pages
            'pages.view',
            'pages.update',
            'pages.toggle',

            // Page Sections
            'page-sections.view',
            'page-sections.update',
            'page-sections.reorder',
            'page-sections.toggle',

            // Website Settings
            'website-settings.view',
            'website-settings.create',
            'website-settings.update',
            'website-settings.delete',
            'website-settings.toggle',

            // Business Hours
            'business-hours.view',
            'business-hours.create',
            'business-hours.update',
            'business-hours.delete',

            // Access Control
            'access-control.roles.view',
            'access-control.roles.assign',
            'access-control.roles.remove',
            'access-control.roles.permissions.manage',

            'access-control.permissions.view',

            'access-control.users.permissions.view',
            'access-control.users.permissions.grant',
            'access-control.users.permissions.revoke',

            'access-control.users.promote-admin',

            'access-control.audit.view',
        ];

        $guard = config(
            'permission.defaults.guard',
            config('auth.defaults.guard', 'web')
        );

        foreach ($permissions as $permission) {
            Permission::firstOrCreate([
                'name' => $permission,
                'guard_name' => $guard,
            ]);
        }
    }
}
