<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        $permissionNames = [
            'website.view',
            'website.create',
            'website.update',
            'website.delete',
            'website.toggle',
            'pages.view',
            'pages.update',
            'pages.toggle',
            'sections.view',
            'sections.update',
            'sections.reorder',
            'sections.toggle',
            'social-links.view',
            'social-links.create',
            'social-links.update',
            'social-links.delete',
            'social-links.toggle',
            'business-hours.view',
            'business-hours.update',
            'roles.view',
            'roles.assign',
            'roles.remove',
            'permissions.view',
            'permissions.assign',
            'permissions.remove',
            'users.view',
            'users.create',
            'users.update',
            'users.delete',
            'users.toggle',
        ];

        foreach ($permissionNames as $permissionName) {
            Permission::findOrCreate($permissionName, 'web');
        }

        $superAdmin = Role::findOrCreate('Super Administrador', 'web');
        $administrator = Role::findOrCreate('Administrador', 'web');
        $manager = Role::findOrCreate('Gerente', 'web');
        $employee = Role::findOrCreate('Funcionário', 'web');

        $superAdmin->syncPermissions(Permission::query()->where('guard_name', 'web')->get());

        $administrator->syncPermissions(Permission::query()
            ->where('guard_name', 'web')
            ->where(fn ($query) => $query
                ->where('name', 'like', 'website.%')
                ->orWhere('name', 'like', 'pages.%')
                ->orWhere('name', 'like', 'sections.%')
                ->orWhere('name', 'like', 'social-links.%')
                ->orWhere('name', 'like', 'business-hours.%')
                ->orWhereIn('name', ['roles.view', 'roles.assign', 'roles.remove', 'permissions.view', 'permissions.assign', 'permissions.remove', 'users.view', 'users.create', 'users.update', 'users.delete', 'users.toggle']))
            ->get());

        $managerPermissions = Permission::query()
            ->whereIn('name', [
                'website.view', 'website.update', 'website.toggle',
                'pages.view', 'pages.update', 'pages.toggle',
                'sections.view', 'sections.update', 'sections.reorder', 'sections.toggle',
            ])
            ->get();
        $manager->syncPermissions($managerPermissions);

        $employee->syncPermissions([]);

        $adminUser = User::query()->where('email', 'josemar@email.com')->first();
        if ($adminUser && ! $adminUser->hasRole($superAdmin)) {
            $adminUser->syncRoles([$superAdmin]);
        }

        app(PermissionRegistrar::class)->forgetCachedPermissions();
    }
}
