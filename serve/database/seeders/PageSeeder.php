<?php

namespace Database\Seeders;

use App\Models\Page;
use Illuminate\Database\Seeder;

class PageSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Page::factory()
        ->count(5)
        ->hasSections(3) // Assuming you have a relationship defined in the Page model for sections
        ->create();
    }
}
