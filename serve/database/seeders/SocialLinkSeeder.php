<?php

namespace Database\Seeders;

use App\Models\SocialLink;
use App\Models\User;
use Illuminate\Database\Seeder;

class SocialLinkSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $datas = [[
                'platform' => 'Facebook',
                'url' => 'Facebook' . fake()->url(),
                'is_active' => true,
                'created_by' => User::all()->random()->id,
            ], [
                'platform' => 'Instagram',
                'url' => 'Instagram' . fake()->url(),
                'is_active' => true,
                'created_by' => User::all()->random()->id,
            ], [
                'platform' => 'Tik Tok',
                'url' => 'Tik Tok' . fake()->url(),
                'is_active' => true,
                'created_by' => User::all()->random()->id,
            ], [
                'platform' => 'Twitter',
                'url' => 'Twitter' . fake()->url(),
                'is_active' => true,
                'created_by' => User::all()->random()->id,
            ]
        ];


        SocialLink::factory()->createMany($datas);
    }
}
