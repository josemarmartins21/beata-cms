<?php

namespace App\Services\Permissions;


use App\Exceptions\ForbiddenPrivilegeException;
use App\Exceptions\InvalidPermissionAssignmentException;
use App\Exceptions\InvalidRoleAssignmentException;
use App\Exceptions\RolePermissionConflictException;
use App\Models\PermissionAudit;
use App\Models\User;
use App\Services\Permissions\Contracts\RolePermissionInterface;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RolePermissionService implements RolePermissionInterface
{
    public const SUPER_ADMIN = 'Super Administrador';

    public const ADMIN = 'Administrador';

    public const GUARD = 'web';

    public function roles(): Collection
    {
        try {
            return Role::query()->orderBy('name')->get();
        } catch (\Throwable $exception) {
            Log::error('RolePermissionService - roles failed', ['message' => $exception->getMessage()]);
            throw new \RuntimeException('Não foi possível recuperar os cargos. Tente novamente.');
        }
    }

    public function role(Role $role): Role
    {
        try {
            $role->load(['permissions' => fn ($query) => $query->orderBy('name')]);

            return $role;
        } catch (\Throwable $exception) {
            Log::error('RolePermissionService - role failed', [
                'message' => $exception->getMessage(),
                'trace' => $exception->getTraceAsString(),
            ]);

            throw new \Exception('Não foi possível consultar o cargo. Tente novamente.', previous: $exception);
        }
    }

    public function permissions(): Collection
    {
        try {
            return Permission::query()->orderBy('name')->get();
        } catch (\Throwable $exception) {
            Log::error('RolePermissionService - permissions failed', ['message' => $exception->getMessage()]);
            throw new \RuntimeException('Não foi possível recuperar as permissões. Tente novamente.');
        }
    }

    public function assignRole(User $actor, User $target, Role $role): void
    {
        $this->assertCanManageRoles($actor);

        if ($role->name === self::SUPER_ADMIN) {
            throw new \Exception('Não é possível modificar o cargo de Super Administrador.');
        }

        if ($role->name === self::ADMIN && ! $actor->hasRole(self::SUPER_ADMIN)) {
            throw new \Exception('Apenas o Super Administrador pode atribuir o cargo de Administrador.');
        }

        try {
            DB::transaction(function () use ($actor, $target, $role): void {
                $target->loadMissing('roles');

                if ($target->hasRole($role->name)) {
                    throw new RolePermissionConflictException('O utilizador já possui este cargo.');
                }

                $before = $target->getRoleNames()->values()->all();
                $target->assignRole($role);
                $after = $target->refresh()->getRoleNames()->values()->all();

                $this->audit($actor, 'user', (string) $target->id, 'role_assigned', 'role', (string) $role->id, $before, $after);
            });
        } catch (ForbiddenPrivilegeException|RolePermissionConflictException|InvalidRoleAssignmentException $exception) {
            throw new \Exception($exception->getMessage(), previous: $exception);
        } catch (\Throwable $exception) {
            Log::error('RolePermissionService - assignRole failed', [
                'message' => $exception->getMessage(),
                'trace' => $exception->getTraceAsString(),
            ]);

            throw new \Exception('Não foi possível atribuir o cargo ao utilizador. Tente novamente.');
        }
    }

    public function removeRole(User $actor, User $target, Role $role): void
    {
        $this->assertCanManageRoles($actor);

        if ($role->name === self::SUPER_ADMIN) {
            throw new \Exception('Não é possível modificar o cargo de Super Administrador.');
        }

        try {
            DB::transaction(function () use ($actor, $target, $role): void {
                $target->loadMissing('roles');

                if (! $target->hasRole($role->name)) {
                    throw new RolePermissionConflictException('O utilizador não possui este cargo.');
                }

                if ($target->roles()->count() <= 1) {
                    throw new InvalidRoleAssignmentException('O utilizador deve possuir pelo menos um cargo.');
                }

                $before = $target->getRoleNames()->values()->all();
                $target->removeRole($role);
                $after = $target->refresh()->getRoleNames()->values()->all();

                $this->audit($actor, 'user', (string) $target->id, 'role_removed', 'role', (string) $role->id, $before, $after);
            });
        } catch (ForbiddenPrivilegeException|RolePermissionConflictException|InvalidRoleAssignmentException $exception) {
            throw new \Exception($exception->getMessage(), previous: $exception);
        } catch (\Throwable $exception) {
            Log::error('RolePermissionService - removeRole failed', [
                'message' => $exception->getMessage(),
                'trace' => $exception->getTraceAsString(),
            ]);

            throw new \Exception('Não foi possível remover o cargo do utilizador. Tente novamente.', previous: $exception);
        }
    }

    public function assignDirectPermission(User $actor, User $target, Permission $permission): void
    {
        $this->assertCanManageRoles($actor);

        if (! str_starts_with($permission->name, 'website.')) {
            throw new \Exception('Só podem ser concedidas permissões relacionadas com a gestão do website.');
        }

        try {
            DB::transaction(function () use ($actor, $target, $permission): void {
                if ($target->hasDirectPermission($permission)) {
                    throw new RolePermissionConflictException('Esta permissão directa já está atribuída ao utilizador.');
                }

                $before = $target->getDirectPermissions()->pluck('name')->sort()->values()->all();
                $target->givePermissionTo($permission);
                $after = $target->refresh()->getDirectPermissions()->pluck('name')->sort()->values()->all();

                $this->audit($actor, 'user', (string) $target->id, 'direct_permission_assigned', 'permission', (string) $permission->id, $before, $after);
            });
        } catch (RolePermissionConflictException|InvalidPermissionAssignmentException $exception) {
            throw new \Exception($exception->getMessage(), previous: $exception);
        } catch (\Throwable $exception) {
            Log::error('RolePermissionService - assignDirectPermission failed', [
                'message' => $exception->getMessage(),
                'trace' => $exception->getTraceAsString(),
            ]);

            throw new \Exception('Não foi possível conceder a permissão directa. Tente novamente.', previous: $exception);
        }
    }

    public function removeDirectPermission(User $actor, User $target, Permission $permission): void
    {
        $this->assertCanManageRoles($actor);

        try {
            DB::transaction(function () use ($actor, $target, $permission): void {
                if (! $target->hasDirectPermission($permission)) {
                    throw new RolePermissionConflictException('Esta permissão não está atribuída directamente ao utilizador.');
                }

                $before = $target->getDirectPermissions()->pluck('name')->sort()->values()->all();
                $target->revokePermissionTo($permission);
                $after = $target->refresh()->getDirectPermissions()->pluck('name')->sort()->values()->all();

                $this->audit($actor, 'user', (string) $target->id, 'direct_permission_removed', 'permission', (string) $permission->id, $before, $after);
            });
        } catch (RolePermissionConflictException|InvalidPermissionAssignmentException $exception) {
            throw new \Exception($exception->getMessage(), previous: $exception);
        } catch (\Throwable $exception) {
            Log::error('RolePermissionService - removeDirectPermission failed', [
                'message' => $exception->getMessage(),
                'trace' => $exception->getTraceAsString(),
            ]);

            throw new \Exception('Não foi possível remover a permissão directa. Tente novamente.', previous: $exception);
        }
    }

    public function assignRolePermission(User $actor, Role $role, Permission $permission): void
    {
        $this->assertCanManageRolePermissions($actor, $role);

        if (! str_starts_with($permission->name, 'website.') && ! in_array($role->name, [self::SUPER_ADMIN, self::ADMIN], true)) {
            throw new \Exception('Este cargo só pode possuir permissões relacionadas com a gestão do website.');
        }

        try {
            DB::transaction(function () use ($actor, $role, $permission): void {
                if ($role->hasPermissionTo($permission)) {
                    throw new RolePermissionConflictException('Esta permissão já pertence ao cargo.');
                }

                $before = $role->permissions()->pluck('name')->sort()->values()->all();
                $role->givePermissionTo($permission);
                $after = $role->refresh()->permissions()->pluck('name')->sort()->values()->all();

                $this->audit($actor, 'role', (string) $role->id, 'role_permission_assigned', 'permission', (string) $permission->id, $before, $after);
            });
        } catch (RolePermissionConflictException|InvalidPermissionAssignmentException|ForbiddenPrivilegeException $exception) {
            throw new \Exception($exception->getMessage(), previous: $exception);
        } catch (\Throwable $exception) {
            Log::error('RolePermissionService - assignRolePermission failed', [
                'message' => $exception->getMessage(),
                'trace' => $exception->getTraceAsString(),
            ]);

            throw new \Exception('Não foi possível atribuir a permissão ao cargo. Tente novamente.', previous: $exception);
        }
    }

    public function removeRolePermission(User $actor, Role $role, Permission $permission): void
    {
        $this->assertCanManageRolePermissions($actor, $role);

        try {
            DB::transaction(function () use ($actor, $role, $permission): void {
                if (! $role->hasPermissionTo($permission)) {
                    throw new RolePermissionConflictException('Esta permissão não pertence ao cargo.');
                }

                $before = $role->permissions()->pluck('name')->sort()->values()->all();
                $role->revokePermissionTo($permission);
                $after = $role->refresh()->permissions()->pluck('name')->sort()->values()->all();

                $this->audit($actor, 'role', (string) $role->id, 'role_permission_removed', 'permission', (string) $permission->id, $before, $after);
            });
        } catch (RolePermissionConflictException|InvalidPermissionAssignmentException|ForbiddenPrivilegeException $exception) {
            throw new \Exception($exception->getMessage(), previous: $exception);
        } catch (\Throwable $exception) {
            Log::error('RolePermissionService - removeRolePermission failed', [
                'message' => $exception->getMessage(),
                'trace' => $exception->getTraceAsString(),
            ]);

            throw new \Exception('Não foi possível remover a permissão do cargo. Tente novamente.', previous: $exception);
        }
    }

    public function effectivePermissions(User $actor, User $target): array
    {
        try {
            $this->assertCanManageRoles($actor);

            $direct = $target->getDirectPermissions()->sortBy('name')->values();
            $inherited = collect();

            foreach ($target->roles as $role) {
                foreach ($role->permissions()->orderBy('name')->get() as $permission) {
                    $inherited->push([
                        'id' => $permission->id,
                        'name' => $permission->name,
                        'role' => $role->name,
                    ]);
                }
            }

            $inherited = $inherited->unique(fn (array $item): string => $item['id'].'|'.$item['name'].'|'.$item['role'])->sortBy('name')->values();

            $effective = $direct->pluck('name')
                ->merge($inherited->pluck('name'))
                ->unique()
                ->sort()
                ->values()
                ->all();

            return [
                'direct' => $direct->map(fn (Permission $permission): array => ['id' => $permission->id, 'name' => $permission->name])->all(),
                'inherited' => $inherited->all(),
                'effective' => $effective,
            ];
        } catch (ForbiddenPrivilegeException $exception) {
            throw new \Exception($exception->getMessage(), previous: $exception);
        } catch (\Throwable $exception) {
            Log::error('RolePermissionService - effectivePermissions failed', [
                'message' => $exception->getMessage(),
                'trace' => $exception->getTraceAsString(),
            ]);

            throw new \Exception('Não foi possível consultar as permissões efectivas. Tente novamente.', previous: $exception);
        }
    }

    public function promoteToAdministrator(User $actor, User $target): void
    {
        try {
            $role = Role::query()
                ->where('name', self::ADMIN)
                ->where('guard_name', self::GUARD)
                ->first();

            if (! $role) {
                throw new \Exception('O cargo Administrador não está configurado.');
            }

            $this->assignRole($actor, $target, $role);
        } catch (ForbiddenPrivilegeException|RolePermissionConflictException|InvalidRoleAssignmentException $exception) {
            throw new \Exception($exception->getMessage(), previous: $exception);
        } catch (\Throwable $exception) {
            Log::error('RolePermissionService - promoteToAdministrator failed', [
                'message' => $exception->getMessage(),
                'trace' => $exception->getTraceAsString(),
            ]);

            throw new \Exception('Não foi possível promover o utilizador.');
        }
    }

    private function assertCanManageRoles(User $actor): void
    {
        if (! $actor->hasAnyRole([self::SUPER_ADMIN, self::ADMIN])) {
            throw new \Exception('Esta operação está reservada ao Super Administrador.');
        }
    }

    private function assertCanManageRolePermissions(User $actor, Role $role): void
    {
        $this->assertCanManageRoles($actor);

        if (in_array($role->name, [self::SUPER_ADMIN, self::ADMIN], true) && ! $actor->hasRole(self::SUPER_ADMIN)) {
            throw new \Exception('Esta operação está reservada ao Super Administrador.');
        }

        if ($role->name === self::SUPER_ADMIN) {
            throw new \Exception('Esta operação está reservada ao Super Administrador.');
        }
    }

    /** @param array<string, mixed>|null $before */
    private function audit(User $actor, string $affectedType, string $affectedId, string $action, string $subjectType, string $subjectId, ?array $before, ?array $after): void
    {
        PermissionAudit::query()->create([
            'actor_id' => $actor->id,
            'affected_type' => $affectedType,
            'affected_id' => $affectedId,
            'action' => $action,
            'subject_type' => $subjectType,
            'subject_id' => $subjectId,
            'before' => $before,
            'after' => $after,
        ]);
    }
}
