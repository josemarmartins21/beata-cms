<?php

namespace Tests\Feature;

use App\Models\SocialLink;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SocialLinkCrudTest extends TestCase
{
    use RefreshDatabase;

    public function test_social_links_can_be_created_listed_shown_updated_and_deleted_without_authentication(): void
    {
        $this->postJson('/api/admin/social-links', [
            'platform' => 'Instagram',
            'url' => 'https://instagram.com/example',
            'is_active' => false,
        ])->assertCreated()
            ->assertJsonPath('data.platform', 'Instagram')
            ->assertJsonPath('data.is_active', false);

        $socialLink = SocialLink::query()->firstOrFail();

        $this->getJson('/api/admin/social-links')->assertOk()
            ->assertJsonPath('data.0.id', $socialLink->id);

        $this->getJson("/api/admin/social-links/{$socialLink->id}")->assertOk()
            ->assertJsonPath('data.url', 'https://instagram.com/example');

        $this->patchJson("/api/admin/social-links/{$socialLink->id}", [
            'url' => 'https://instagram.com/updated',
            'is_active' => true,
        ])->assertOk()
            ->assertJsonPath('data.url', 'https://instagram.com/updated')
            ->assertJsonPath('data.is_active', true);

        $this->deleteJson("/api/admin/social-links/{$socialLink->id}")->assertOk();

        $this->assertDatabaseMissing('social_links', ['id' => $socialLink->id]);
    }

    public function test_platform_must_be_unique(): void
    {
        SocialLink::factory()->create(['platform' => 'Instagram']);

        $this->postJson('/api/admin/social-links', [
            'platform' => 'Instagram',
            'url' => 'https://instagram.com/another',
        ])->assertUnprocessable()
            ->assertJsonValidationErrors('platform');
    }

    public function test_different_platforms_can_use_the_same_url(): void
    {
        SocialLink::factory()->create([
            'platform' => 'Instagram',
            'url' => 'https://social.example/company',
        ]);

        $this->postJson('/api/admin/social-links', [
            'platform' => 'Facebook',
            'url' => 'https://social.example/company',
        ])->assertCreated();
    }

    public function test_crud_routes_allow_manual_testing_without_authentication(): void
    {
        $this->getJson('/api/admin/social-links')->assertOk();
    }

    public function test_social_link_visibility_can_be_toggled(): void
    {
        $socialLink = SocialLink::factory()->create(['is_active' => false]);

        $this->patchJson("/api/admin/social-links/{$socialLink->id}/toggle")
            ->assertOk()
            ->assertJsonPath('data.is_active', true);

        $this->assertTrue($socialLink->refresh()->is_active);

        $this->patchJson("/api/admin/social-links/{$socialLink->id}/toggle")
            ->assertOk()
            ->assertJsonPath('data.is_active', false);

        $this->assertFalse($socialLink->refresh()->is_active);
    }
}
