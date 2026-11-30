<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            ['slug' => 'audio', 'name' => 'Audio', 'emoji' => '🎧', 'hue' => 250, 'position' => 1],
            ['slug' => 'wearables', 'name' => 'Wearables', 'emoji' => '⌚', 'hue' => 170, 'position' => 2],
            ['slug' => 'home', 'name' => 'Home', 'emoji' => '🏠', 'hue' => 45, 'position' => 3],
            ['slug' => 'accessories', 'name' => 'Accessories', 'emoji' => '🔌', 'hue' => 265, 'position' => 4],
        ];

        DB::transaction(function () use ($categories) {
            Category::query()->delete();

            foreach ($categories as $category) {
                Category::create($category);
            }
        });
    }
}
