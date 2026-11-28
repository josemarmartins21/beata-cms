<?php

namespace Tests\Feature;

use App\Models\Page;
use App\Models\PageSection;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class PageSectionManagementTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Sanctum::actingAs(User::factory()->create());
    }

    public function test_sections_are_listed_by_position_and_can_be_shown(): void
    {
        $page = Page::factory()->create();
        $secondSection = PageSection::factory()->for($page)->create(['key' => 'about', 'position' => 2]);
        $firstSection = PageSection::factory()->for($page)->create(['key' => 'hero', 'position' => 1]);

        $this->getJson("/api/admin/pages/{$page->id}/sections")
            ->assertOk()
            ->assertJsonPath('data.0.id', $firstSection->id)
            ->assertJsonPath('data.1.id', $secondSection->id);

        $this->getJson("/api/admin/pages/{$page->id}/sections/{$secondSection->id}")
            ->assertOk()
            ->assertJsonPath('data.key', 'about')
            ->assertJsonPath('data.position', 2);
    }

    public function test_section_content_can_be_updated_without_changing_protected_fields(): void
    {
        $page = Page::factory()->create();
        $section = PageSection::factory()->for($page)->create(['key' => 'about', 'title' => 'Antes']);

        $this->patchJson("/api/admin/pages/{$page->id}/sections/{$section->id}", [
            'title' => 'A nossa história',
            'content' => [
                'description' => 'Conheça o restaurante.',
                'gallery' => [
                    ['url' => '/media/interior.jpg', 'caption' => 'Sala principal'],
                ],
            ],
        ])->assertOk()
            ->assertJsonPath('data.title', 'A nossa história')
            ->assertJsonPath('data.content.description', 'Conheça o restaurante.')
            ->assertJsonPath('data.content.gallery.0.caption', 'Sala principal')
            ->assertJsonPath('data.key', 'about');

        $this->patchJson("/api/admin/pages/{$page->id}/sections/{$section->id}", [
            'key' => 'changed',
        ])->assertUnprocessable()
            ->assertJsonValidationErrors('key');

        $this->patchJson("/api/admin/pages/{$page->id}/sections/{$section->id}", [
            'type' => 'legacy',
        ])->assertUnprocessable()
            ->assertJsonValidationErrors('type');

        $this->patchJson("/api/admin/pages/{$page->id}/sections/{$section->id}", [
            'image' => '/media/image.jpg',
        ])->assertUnprocessable()
            ->assertJsonValidationErrors('image');

        $this->patchJson("/api/admin/pages/{$page->id}/sections/{$section->id}", [
            'content' => 'not-an-object',
        ])->assertUnprocessable()
            ->assertJsonValidationErrors('content');
    }

    public function test_visibility_can_be_activated_and_deactivated_using_requested_state(): void
    {
        $page = Page::factory()->create(['status' => true]);
        $section = PageSection::factory()->for($page)->create(['is_visible' => false]);
        PageSection::factory()->for($page)->create(['is_visible' => true]);

        $this->patchJson("/api/admin/pages/{$page->id}/sections/{$section->id}/visibility", [
            'is_visible' => true,
        ])->assertOk()->assertJsonPath('data.is_visible', true);

        $this->patchJson("/api/admin/pages/{$page->id}/sections/{$section->id}/visibility", [
            'is_visible' => false,
        ])->assertOk()->assertJsonPath('data.is_visible', false);
    }

    public function test_last_visible_section_of_published_page_cannot_be_deactivated(): void
    {
        $page = Page::factory()->create(['status' => true]);
        $section = PageSection::factory()->for($page)->create(['is_visible' => true]);

        $this->patchJson("/api/admin/pages/{$page->id}/sections/{$section->id}/visibility", [
            'is_visible' => false,
        ])->assertUnprocessable()
            ->assertJsonPath('success', false);

        $this->assertTrue($section->refresh()->is_visible);
    }

    public function test_reordering_requires_exact_ids_for_the_same_page(): void
    {
        $page = Page::factory()->create();
        $firstSection = PageSection::factory()->for($page)->create(['position' => 0]);
        $secondSection = PageSection::factory()->for($page)->create(['position' => 1]);

        $this->patchJson("/api/admin/pages/{$page->id}/sections/reorder", [
            'section_ids' => [$secondSection->id, $firstSection->id],
        ])->assertOk()
            ->assertJsonPath('data.0.id', $secondSection->id)
            ->assertJsonPath('data.1.id', $firstSection->id);

        $this->assertSame(0, $secondSection->refresh()->position);
        $this->assertSame(1, $firstSection->refresh()->position);
    }

    public function test_section_cannot_be_accessed_through_another_page(): void
    {
        $page = Page::factory()->create();
        $otherPage = Page::factory()->create();
        $section = PageSection::factory()->for($otherPage)->create();

        $this->getJson("/api/admin/pages/{$page->id}/sections/{$section->id}")
            ->assertNotFound();
    }
}
