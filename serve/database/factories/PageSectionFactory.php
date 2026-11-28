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
        $user = User::query()->inRandomOrder()->first();

        return [
            'page_id' => Page::factory(),
            'key' => fake()->unique()->slug(2),
            'title' => fake()->sentence(3),
            'content' => [
                'description' => fake()->paragraph(),
                'image' => ['url' => fake()->imageUrl(), 'alt' => fake()->sentence(3)],
            ],
            'is_visible' => true,
            'position' => fake()->numberBetween(1, 5),
            'created_by' => $user ? $user->id : null,
        ];
    }
}
