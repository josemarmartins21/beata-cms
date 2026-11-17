<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\WebsiteSetting;
use Illuminate\Database\Seeder;

class WebsiteSettingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::factory(5)->has(WebsiteSetting::factory()->count(1), 'createdWebsiteSettings')->create();
    }
}
