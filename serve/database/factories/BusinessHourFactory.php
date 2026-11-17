<?php

namespace Database\Factories;

use App\Models\BusinessHour;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<BusinessHour>
 */
class BusinessHourFactory extends Factory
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
            'day_of_week' => fake()->numberBetween(1, 7),
            'opens_at' => fake()->time('H:i:s'),
            'closes_at' => fake()->time('H:i:s'),
            'is_closed' => false,
            'created_by' => $user ? $user->id : null,
        ];
    }
}
