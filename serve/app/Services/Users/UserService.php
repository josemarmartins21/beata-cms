<?php

namespace App\Services\Users;

use App\Models\User;
use App\Services\Users\Contracts\UserInterface;
use Exception;
use Illuminate\Support\Facades\Log;

class UserService implements UserInterface
{
    public function index(?string $name = null)
    {
        try {
            $users = User::query()
                ->with('roles')
                ->when($name !== null && $name !== '', function ($query) use ($name) {
                    $query->where('name', 'LIKE', '%'.$name.'%');
                })
                ->get();

            return $users;
        } catch (\Throwable $th) {
            Log::error('UserService - index method failed', [
                'message' => $th->getMessage(),
            ]);

            throw new Exception('Erro ao buscar usuários. Por favor, tente novamente.', 500);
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

            throw new Exception('Erro ao atualizar usuário. Tente novamente.', 500, $exception);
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

            throw new Exception('Erro ao alterar o status do usuário. Tente novamente.', 500, $exception);
        }
    }
}
