<?php

namespace Database\Factories;

use App\Models\Coupon;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Coupon>
 */
class CouponFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'code' => strtoupper(fake()->unique()->bothify('SAVE##??')),
            'type' => Coupon::TYPE_PERCENT,
            'value' => 10,
            'min_subtotal_cents' => null,
            'label' => '10% off your order',
            'is_active' => true
        ];
    }

    public function freeShipping(): static
    {
        return $this->state([
            'type' => Coupon::TYPE_SHIPPING,
            'value' => null,
            'label' => 'Free shipping'
        ]);
    }

    public function incative(): static
    {
        return $this->state(['is_active' => false]);
    }
}
