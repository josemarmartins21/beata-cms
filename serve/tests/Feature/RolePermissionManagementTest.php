<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class RolePermissionManagementTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(RolePermissionSeeder::class);
    }

    public function test_administrative_permissions_require_authentication(): void
    {
        $this->getJson('/api/v1/roles')->assertUnauthorized();
        $this->getJson('/api/v1/permissions')->assertUnauthorized();
    }

    public function test_super_administrator_can_promote_a_user(): void
    {
        $superAdmin = User::factory()->create();
        $superAdmin->assignRole('Super Administrador');

        $target = User::factory()->create();
        $target->assignRole('Gerente');

        $this->actingAs($superAdmin, 'sanctum')
            ->putJson("/api/v1/users/{$target->id}/roles/administrator")
            ->assertOk();

        $this->assertTrue($target->refresh()->hasRole('Administrador'));
    }

    public function test_administrator_cannot_promote_a_user(): void
    {
        $administrator = User::factory()->create();
        $administrator->assignRole('Administrador');

        $target = User::factory()->create();
        $target->assignRole('Gerente');

        $this->actingAs($administrator, 'sanctum')
            ->putJson("/api/v1/users/{$target->id}/roles/administrator")
            ->assertForbidden();
    }

    public function test_direct_permissions_are_limited_to_website_permissions(): void
    {
        $superAdmin = User::factory()->create();
        $superAdmin->assignRole('Super Administrador');

        $target = User::factory()->create();
        $target->assignRole('Gerente');

        $permission = Permission::findOrCreate('roles.view', 'web');

        $this->actingAs($superAdmin, 'sanctum')
            ->putJson("/api/v1/users/{$target->id}/permissions/{$permission->id}")
            ->assertUnprocessable();
    }

    public function test_last_role_cannot_be_removed(): void
    {
        $superAdmin = User::factory()->create();
        $superAdmin->assignRole('Super Administrador');

        $target = User::factory()->create();
        $target->assignRole('Gerente');
        $managerRole = Role::findByName('Gerente', 'web');

        $this->actingAs($superAdmin, 'sanctum')
            ->deleteJson("/api/v1/users/{$target->id}/roles/{$managerRole->id}")
            ->assertStatus(409);

        $this->assertTrue($target->refresh()->hasRole('Gerente'));
    }
}
