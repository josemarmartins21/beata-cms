<?php

namespace App\Http\Controllers\Users;

use App\Http\Controllers\Controller;
use App\Http\Resources\Admin\Users\UserResource;
use App\Models\User;
use App\Services\Permissions\Contracts\RolePermissionInterface;
use App\Services\Users\Contracts\UserInterface;
use App\Traits\HttpResponse;
use App\Traits\PermissionChecker;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules;

class UserController extends Controller
{
    use HttpResponse, PermissionChecker;

    public function __construct(
        private UserInterface $userService,
        private RolePermissionInterface $rolePermissionService,
    ) {}

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        try {
            $this->checkPermission('viewAny', User::class);

            $validated = $request->validate([
                'name' => ['nullable', 'string'],
            ]);

            $users = $this->userService->index($validated['name'] ?? null);

            return $this->success(UserResource::collection($users));

        } catch (\Throwable $th) {
            return $this->error($th->getMessage(), $th->getCode() === 403 ? 403 : 500);
        }
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $this->checkPermission('create', User::class);

        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            'role' => ['nullable', 'string', 'exists:roles,name'],
        ]);

        $user = User::query()->create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->string('password')),
        ]);

        if ($request->role) {
            $this->rolePermissionService->assignRole(Auth::user(), $user->to, $request?->role);
        }

        return $this->success(
            $user->toResource(UserResource::class),
            'Usuário criado com sucesso.',
            201,
        );
    }

    /**
     * Display the specified resource.
     */
    public function show(User $user)
    {
        $this->checkPermission('view', User::class);

        return $this->success(
            $user->toResource(UserResource::class),
        );
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, User $user)
    {
        $this->checkPermission('update', User::class);

        $validated = $request->validate([
            'name' => ['sometimes', 'required', 'string', 'max:255'],
            'email' => ['sometimes', 'required', 'string', 'lowercase', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->getKey())],
        ]);

        try {
            $updatedUser = $this->userService->update($validated, $user);

            return $this->success(
                $updatedUser->toResource(UserResource::class),
                'Usuário atualizado com sucesso.',
            );
        } catch (Exception $exception) {
            return $this->error($exception->getMessage(), $exception->getCode() === 403 ? 403 : 500);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(User $user)
    {
        try {
            $this->checkPermission('delete', User::class);

            if ($user->hasRole('Super Administrador')) {
                return $this->error('Não é possível excluir um usuário com o papel de Super Administrador.', 403);
            }

            $deleted = $user->deleteOrFail();

            return $this->success(
                ['status' => $deleted],
                null,
                204,
            );
        } catch (Exception $exception) {
            return $this->error($exception->getMessage(), $exception->getCode() === 403 ? 403 : 500);
        }
    }
}
