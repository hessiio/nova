<?php

namespace Database\Factories;

use App\Models\Category;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Category>
 */
class CategoryFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $name = fake()->unique()->words(2, true);

        return [
            'slug' => Str::slug($name),
            'name' => Str::title($name),
            'emoji' => fake()->randomElement(['🎧', '⌚', '🏠', '🔌']),
            'icon_url' => null,
            'hue' => fake()->numberBetween(0, 360),
            'position' => 0
        ];
    }
}
