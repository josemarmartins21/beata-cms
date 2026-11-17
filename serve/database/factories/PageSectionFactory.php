<?php

namespace Database\Factories;

use App\Models\Page;
use App\Models\PageSection;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<PageSection>
 */
class PageSectionFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $user = User::all()->random(); 
        return [
            'page_id' => Page::factory(),
            'title' => fake()->sentence(3),
            'type' => fake()->randomElement(['text', 'image', 'video']),
            'content' => [
                'text' => fake()->paragraph(),
                'image_url' => fake()->imageUrl(),
                'video_url' => fake()->url(),
            ],
            'image_path' => null,
            'is_visible' => true,
            'sort_order' => fake()->numberBetween(1, 5),
            'created_by' => $user ? $user->id : null,
        ];
    }
}
