<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UserStatusTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_status_can_be_toggled(): void
    {
        $this->seed(RolePermissionSeeder::class);

        $administrator = User::factory()->create();
        $administrator->assignRole('Super Administrador');

        $user = User::factory()->create(['status' => false]);

        $this->actingAs($administrator, 'sanctum')
            ->patchJson("/api/admin/users/{$user->id}/toggle")
            ->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('message', 'Usuário ativado com sucesso.')
            ->assertJsonPath('data.status', true);

        $this->assertTrue($user->refresh()->status);

        $this->patchJson("/api/admin/users/{$user->id}/toggle")
            ->assertOk()
            ->assertJsonPath('message', 'Usuário desativado com sucesso.')
            ->assertJsonPath('data.status', false);

        $this->assertFalse($user->refresh()->status);
    }
}
