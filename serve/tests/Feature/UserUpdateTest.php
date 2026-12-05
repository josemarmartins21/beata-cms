<?php

namespace Tests\Feature;

use App\Models\User;
use App\Services\Users\Contracts\UserInterface;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Mockery\MockInterface;
use RuntimeException;
use Tests\TestCase;

class UserUpdateTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_be_updated_and_updated_data_is_returned(): void
    {
        $user = User::factory()->create(['status' => false]);

        $this->actingAs(User::factory()->create(), 'sanctum')
            ->patchJson("/api/admin/users/{$user->id}", [
                'name' => 'Nome atualizado',
                'email' => 'updated@example.com',
                'password' => 'Password123!',
                'password_confirmation' => 'Password123!',
                'status' => true,
            ])
            ->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('message', 'Usuário atualizado com sucesso.')
            ->assertJsonPath('data.id', $user->id)
            ->assertJsonPath('data.name', 'Nome atualizado')
            ->assertJsonPath('data.email', 'updated@example.com')
            ->assertJsonPath('data.status', true);

        $this->assertTrue(Hash::check('Password123!', $user->refresh()->password));
    }

    public function test_user_email_must_remain_unique_when_updated(): void
    {
        $user = User::factory()->create(['name' => 'Nome original']);
        $existingUser = User::factory()->create(['email' => 'taken@example.com']);

        $this->actingAs(User::factory()->create(), 'sanctum')
            ->patchJson("/api/admin/users/{$user->id}", [
                'name' => 'Nome alterado',
                'email' => $existingUser->email,
            ])
            ->assertUnprocessable()
            ->assertJsonValidationErrors('email');

        $this->assertSame('Nome original', $user->refresh()->name);
    }

    public function test_service_exceptions_are_returned_as_api_errors(): void
    {
        $user = User::factory()->create();

        $this->mock(UserInterface::class, function (MockInterface $mock): void {
            $mock->shouldReceive('update')
                ->once()
                ->andThrow(new RuntimeException('Erro ao atualizar usuário. Tente novamente.'));
        });

        $this->actingAs(User::factory()->create(), 'sanctum')
            ->patchJson("/api/admin/users/{$user->id}", ['name' => 'Nome atualizado'])
            ->assertInternalServerError()
            ->assertJsonPath('success', false)
            ->assertJsonPath('message', 'Erro ao atualizar usuário. Tente novamente.');
    }
}
