<?php

namespace Database\Factories;

use App\Models\Page;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Page>
 */
class PageFactory extends Factory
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
            'title' => fake()->sentence(3),
            'slug' => fake()->unique()->slug(),
            'status' => true,
            'created_by' => $user ? $user->id : null,
        ];
    }
}
