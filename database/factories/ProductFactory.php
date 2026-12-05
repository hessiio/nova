<?php

namespace Database\Factories;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Product>
 */
class ProductFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $name = fake()->unique()->words(3, true);

        return [
            'category_id' => Category::factory(),
            'slug' => Str::slug($name),
            'name' => Str::title($name),
            'description' => fake()->sentence(14),
            'features' => fake()->sentence(4),
            'emoji' => fake()->randomElement(['🎧', '🎵', '🔊', '⌚', '💡', '☕', '💻', '🔌']),
            'image_url' => null,
            'hue' => fake()->numberBetween(0, 360),
            'price_cents' => fake()->numberBetween(1999, 24999),
            'compare_at_cents' => null,
            'rating' => fake()->randomFloat(1, 3.5, 5),
            'reviews_count' => fake()->numberBetween(5, 1500),
            'stock' => fake()->numberBetween(5, 100),
            'is_featured' => false,
            'released_at' => now()->subDays(fake()->numberBetween(1, 90))
        ];
    }

    public function featured(): static
    {
        return $this->state(['is_featured' => true]);
    }

    public function soldOut(): static
    {
        return $this->state(['stock' => 0]);
    }

    public function onSale(int $percentOff = 25): static
    {
        return $this->state(fn(array $attributes) => [
            'compare_at_cents' => (int) round($attributes['price_cents'] / (1 - $percentOff / 100)),
        ]);
    }
}
