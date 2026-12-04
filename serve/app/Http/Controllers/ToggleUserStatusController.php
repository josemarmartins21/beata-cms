<?php

namespace App\Http\Controllers;

use App\Http\Resources\Admin\UserResource;
use App\Models\User;
use App\Services\Contracts\UserInterface;
use App\Traits\HttpResponse;
use App\Traits\PermissionChecker;
use Exception;

class ToggleUserStatusController extends Controller
{
    use HttpResponse, PermissionChecker;

    public function __construct(private readonly UserInterface $userService) {}

    public function __invoke(User $user)
    {
        try {
            $this->checkPermission('changeStatus', User::class);

            $updatedUser = $this->userService->toggle($user);
            $message = $updatedUser->status
                ? 'Usuário ativado com sucesso.'
                : 'Usuário desativado com sucesso.';

            return $this->success(
                $updatedUser->toResource(UserResource::class),
                $message,
            );
        } catch (Exception $exception) {
            return $this->error($exception->getMessage(), $exception->getCode() === 403 ? 403 : 500);
        }
    }
}
