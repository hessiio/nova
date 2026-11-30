<?php

namespace Database\Factories;

use App\Models\Order;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Order>
 */
class OrderFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $subtotal = fake()->numberBetween(2000, 30000);
        $tax = (int) round($subtotal * 0.08);

        return [
            'number' => Order::generateNumber(),
            'user_id' => null,
            'coupon_code' => null,
            'customer_name' => fake()->name(),
            'email' => fake()->safeEmail(),
            'phone' => fake()->numerify('+1 555 ### ####'),
            'address' => fake()->streetAddress(),
            'city' => fake()->city(),
            'postal_code' => fake()->postcode(),
            'country' => 'United States',
            'card_last4' => '4242',
            'subtotal_cents' => $subtotal,
            'discount_cents' => 0,
            'shipping_cents' => 0,
            'tax_cents' => $tax,
            'total_cents' => $subtotal + $tax
        ];
    }
}
