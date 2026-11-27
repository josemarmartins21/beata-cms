<?php

namespace Tests\Feature;

use App\Models\Page;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PageManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_pages_can_be_listed_and_shown(): void
    {
        $page = Page::factory()->create(['title' => 'Sobre nós']);

        $this->getJson('/api/admin/pages')->assertOk()
            ->assertJsonPath('data.0.id', $page->id)
            ->assertJsonPath('data.0.title', 'Sobre nós')
            ->assertJsonPath('data.0.status', true);

        $this->getJson("/api/admin/pages/{$page->id}")->assertOk()
            ->assertJsonPath('data.id', $page->id)
            ->assertJsonPath('data.title', 'Sobre nós');
    }

    public function test_page_title_can_be_updated_without_changing_visibility(): void
    {
        $page = Page::factory()->create(['status' => false]);

        $this->patchJson("/api/admin/pages/{$page->id}", [
            'title' => 'A nossa história',
            'status' => true,
        ])->assertOk()
            ->assertJsonPath('data.title', 'A nossa história')
            ->assertJsonPath('data.status', false);

        $this->assertFalse($page->refresh()->status);
    }

    public function test_page_title_is_required_when_provided(): void
    {
        $page = Page::factory()->create();

        $this->patchJson("/api/admin/pages/{$page->id}", ['title' => ''])
            ->assertUnprocessable()
            ->assertJsonValidationErrors('title');
    }

    public function test_page_visibility_can_be_toggled(): void
    {
        Page::factory()->create(['status' => true]);
        $page = Page::factory()->create(['status' => false]);

        $this->patchJson("/api/admin/pages/{$page->id}/toggle")
            ->assertOk()
            ->assertJsonPath('data.status', true);

        $this->assertTrue($page->refresh()->status);
    }

    public function test_last_active_page_cannot_be_deactivated(): void
    {
        $page = Page::factory()->create(['status' => true]);

        $this->patchJson("/api/admin/pages/{$page->id}/toggle")
            ->assertUnprocessable()
            ->assertJsonPath('success', false);

        $this->assertTrue($page->refresh()->status);
    }

    public function test_public_pages_only_include_active_pages_and_hidden_pages_return_not_found(): void
    {
        $activePage = Page::factory()->create(['status' => true, 'slug' => 'about']);
        Page::factory()->create(['status' => false, 'slug' => 'draft']);

        $this->getJson('/api/public/pages')->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.id', $activePage->id);

        $this->getJson('/api/public/pages/about')->assertOk()
            ->assertJsonPath('data.id', $activePage->id);

        $this->getJson('/api/public/pages/draft')->assertNotFound();
    }
}
