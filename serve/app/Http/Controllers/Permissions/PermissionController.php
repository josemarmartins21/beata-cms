<?php

namespace App\Http\Controllers\Permissions;

use App\Http\Controllers\Controller;
use App\Http\Resources\Admin\Permissions\PermissionResource;
use App\Models\Permission;
use App\Models\User;
use App\Services\Permissions\Contracts\RolePermissionInterface;
use App\Traits\HttpResponse;
use App\Traits\PermissionChecker;
use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PermissionController extends Controller
{
    use HttpResponse, PermissionChecker;

    public function __construct(private readonly RolePermissionInterface $rolePermissionService) {}

    public function index(): JsonResponse
    {
        try {
            $this->checkPermission('viewAny', Permission::class);

            return $this->success(PermissionResource::collection($this->rolePermissionService->permissions()));
        } catch (Exception $exception) {
            return $this->error($exception->getMessage(), 500);
        }
    }

    public function assignDirect(Request $request, User $user, Permission $permission): JsonResponse
    {
        try {
            $this->checkPermission('assign', Permission::class);

            $this->rolePermissionService->assignDirectPermission($request->user(), $user, $permission);

            return $this->success([], 'Permissão concedida com sucesso.');
        } catch (Exception $exception) {
            return $this->error($exception->getMessage(), 500);
        }
    }

    public function removeDirect(Request $request, User $user, Permission $permission): JsonResponse
    {
        try {
            $this->checkPermission('remove', Permission::class);

            $this->rolePermissionService->removeDirectPermission($request->user(), $user, $permission);

            return $this->success([], 'Permissão directa removida com sucesso.');
        } catch (Exception $exception) {
            return $this->error($exception->getMessage(), 500);
        }
    }

    public function effective(Request $request, User $user): JsonResponse
    {
        try {
            $this->checkPermission('viewAny', Permission::class);

            return $this->success($this->rolePermissionService->effectivePermissions($request->user(), $user));
        } catch (Exception $exception) {
            return $this->error($exception->getMessage(), 500);
        }
    }
}
