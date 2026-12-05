<?php

namespace App\Http\Controllers\Permissions;

use App\Http\Controllers\Controller;
use App\Http\Resources\Admin\Permissions\RoleDetailResource;
use App\Http\Resources\Admin\Permissions\RoleResource;
use App\Models\Permission;
use App\Models\Role;
use App\Models\User;
use App\Services\Permissions\Contracts\RolePermissionInterface;
use App\Traits\HttpResponse;
use App\Traits\PermissionChecker;
use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class RoleController extends Controller
{
    use HttpResponse, PermissionChecker;

    public function __construct(private readonly RolePermissionInterface $rolePermissionService) {}

    public function index(): JsonResponse
    {
        try {
            $this->checkPermission('viewAny', Role::class);

            return $this->success(RoleResource::collection($this->rolePermissionService->roles()));
        } catch (Exception $exception) {
            return $this->error($exception->getMessage(), 500);
        }
    }

    public function show(Role $role): JsonResponse
    {
        try {
            $this->checkPermission('view', Role::class);

            return $this->success(new RoleDetailResource($this->rolePermissionService->role($role)));
        } catch (Exception $exception) {
            return $this->error($exception->getMessage(), 500);
        }
    }

    public function assign(Request $request, User $user, Role $role): JsonResponse
    {
        try {
            $this->checkPermission('assign', Role::class);

            $this->rolePermissionService->assignRole($request->user(), $user, $role);

            return $this->success([], 'Cargo atribuído com sucesso.');
        } catch (Exception $exception) {
            return $this->error($exception->getMessage(), 500);
        }
    }

    public function remove(Request $request, User $user, Role $role): JsonResponse
    {
        try {
            $this->checkPermission('remove', Role::class);

            $this->rolePermissionService->removeRole($request->user(), $user, $role);

            return $this->success([], 'Cargo removido com sucesso.');
        } catch (Exception $exception) {
            return $this->error($exception->getMessage(), 500);
        }
    }

    public function assignPermission(Request $request, Role $role, Permission $permission): JsonResponse
    {
        try {
            $this->checkPermission('assign', Permission::class);

            $this->rolePermissionService->assignRolePermission($request->user(), $role, $permission);

            return $this->success([], 'Permissão atribuída ao cargo com sucesso.');
        } catch (Exception $exception) {
            return $this->error($exception->getMessage(), 500);
        }
    }

    public function removePermission(Request $request, Role $role, Permission $permission): JsonResponse
    {
        try {
            $this->checkPermission('remove', Permission::class);

            $this->rolePermissionService->removeRolePermission($request->user(), $role, $permission);

            return $this->success([], 'Permissão removida do cargo com sucesso.');
        } catch (Exception $exception) {
            return $this->error($exception->getMessage(), 500);
        }
    }

    public function promote(Request $request, User $user): JsonResponse
    {
        try {
            $this->rolePermissionService->promoteToAdministrator($request->user(), $user);

            return $this->success([], 'Utilizador promovido a Administrador com sucesso.');
        } catch (Exception $exception) {
            return $this->error($exception->getMessage(), 500);
        }
    }
}
