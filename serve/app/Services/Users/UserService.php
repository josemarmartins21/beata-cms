<?php

namespace App\Services\Users;

use App\Exceptions\ForbiddenPrivilegeException;
use App\Exceptions\ServiceException;
use App\Models\User;
use App\Services\Users\Contracts\UserInterface;
use Illuminate\Support\Facades\Log;

class UserService implements UserInterface
{
    public function index(?string $name = null)
    {
        try {
            return User::query()
                ->with('roles')
                ->when($name !== null && $name !== '', function ($query) use ($name) {
                    $query->where('name', 'LIKE', '%'.$name.'%');
                })
                ->get();
        } catch (\Throwable $exception) {
            Log::error('UserService - index method failed', ['message' => $exception->getMessage()]);

            throw new ServiceException('Erro ao buscar usuários. Por favor, tente novamente.', 500, $exception);
        }
    }

    /** @param array<string, mixed> $data */
    public function update(array $data, User $user): User
    {
        try {
            $user->updateOrFail($data);

            return $user->refresh()->load('roles');
        } catch (\Throwable $exception) {
            Log::error('UserService - update method failed', [
                'user_id' => $user->getKey(),
                'message' => $exception->getMessage(),
            ]);

            throw new ServiceException('Erro ao atualizar usuário. Tente novamente.', 500, $exception);
        }
    }

    public function toggle(User $user): User
    {
        try {
            $user->updateOrFail(['status' => ! (bool) $user->status]);

            return $user->refresh()->load('roles');
        } catch (\Throwable $exception) {
            Log::error('UserService - toggle method failed', [
                'user_id' => $user->getKey(),
                'message' => $exception->getMessage(),
            ]);

            throw new ServiceException('Erro ao alterar o status do usuário. Tente novamente.', 500, $exception);
        }
    }

    public function delete(User $user): bool
    {
        if ($user->hasRole('Super Administrador')) {
            throw new ForbiddenPrivilegeException('Não é possível excluir um usuário com o papel de Super Administrador.');
        }

        try {
            return $user->deleteOrFail();
        } catch (\Throwable $exception) {
            Log::error('UserService - delete method failed', [
                'user_id' => $user->getKey(),
                'message' => $exception->getMessage(),
            ]);

            throw new ServiceException('Erro ao excluir usuário. Tente novamente.', 500, $exception);
        }
    }
}
