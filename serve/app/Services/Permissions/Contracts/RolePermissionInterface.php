<?php

namespace App\Services\Permissions\Contracts;

use App\Models\User;
use Illuminate\Database\Eloquent\Collection;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

interface RolePermissionInterface
{
    /** @return Collection<int, Role> */
    public function roles(): Collection;

    public function role(Role $role): Role;

    /** @return Collection<int, Permission> */
    public function permissions(): Collection;

    public function assignRole(User $actor, User $target, Role $role): void;

    public function removeRole(User $actor, User $target, Role $role): void;

    public function assignDirectPermission(User $actor, User $target, Permission $permission): void;

    public function removeDirectPermission(User $actor, User $target, Permission $permission): void;

    public function assignRolePermission(User $actor, Role $role, Permission $permission): void;

    public function removeRolePermission(User $actor, Role $role, Permission $permission): void;

    public function promoteToAdministrator(User $actor, User $target): void;

    public function effectivePermissions(User $actor, User $target): array;
}
