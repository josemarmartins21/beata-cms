<?php

namespace Database\Factories;

use App\Models\User;
use App\Models\WebsiteSetting;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<WebsiteSetting>
 */
class WebsiteSettingFactory extends Factory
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
            'name' => fake()->company(),
            'description' => fake()->paragraph(),
            'logo_path' => null,
            'phone' => fake()->numerify('+244 9## ### ###'),
            'email' => fake()->companyEmail(),
            'address' => fake()->address(),
            'plus_code' => null,
            'latitude' => fake()->latitude(),
            'longitude' => fake()->longitude(),
            'currency' => 'AOA',
            'is_active' => true,
            'created_by' => $user ? $user->id : null,
        ];
    }
}
