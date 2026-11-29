<?php

namespace App\Traits;

use App\Exceptions\ForbiddenPrivilegeException;
use Illuminate\Support\Facades\Gate;

trait PermissionChecker
{
    /**
     * Check if the user has the required permission.
     *
     * @param string $permission
     * @throws ForbiddenPrivilegeException
     */
    public function checkPermission(string $method, string $class): void
    {
        $allowed = Gate::inspect($method, $class)->allowed();

        if (!$allowed) {
            throw new \Exception('Você não tem permissão para realizar esta ação.');
        }   
    }
}