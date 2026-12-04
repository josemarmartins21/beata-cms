<?php

namespace Tests\Feature;

use App\Exceptions\ForbiddenPrivilegeException;
use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UserDeletionTest extends TestCase
{
    use RefreshDatabase;

    public function test_super_administrator_cannot_be_deleted(): void
    {
        $this->seed(RolePermissionSeeder::class);

        $superAdministrator = User::factory()->create();
        $superAdministrator->assignRole('Super Administrador');

        try {
            $superAdministrator->delete();
            $this->fail('A exclusão do Super Administrador deveria ser bloqueada.');
        } catch (ForbiddenPrivilegeException $exception) {
            $this->assertSame(403, $exception->getCode());
            $this->assertSame(
                'Não é possível excluir um usuário com o papel de Super Administrador.',
                $exception->getMessage(),
            );
        }

        $this->assertDatabaseHas('users', ['id' => $superAdministrator->id]);
    }
}
