<?php

namespace App\Services;

use App\Models\User;
use App\Services\Contracts\UserInterface;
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
}
