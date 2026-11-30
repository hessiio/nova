<?php

namespace Database\Seeders;

use App\Models\Coupon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CouponSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $coupons = [
            ['code' => 'SAVE10', 'type' => Coupon::TYPE_PERCENT, 'value' => 10, 'min_subtotal_cents' => null, 'label' => '10% off your order'],
            ['code' => 'WELCOME20', 'type' => Coupon::TYPE_PERCENT, 'value' => 20, 'min_subtotal_cents' => 10000, 'label' => '20% off orders over $100'],
            ['code' => 'FREESHIP', 'type' => Coupon::TYPE_SHIPPING, 'value' => null, 'min_subtotal_cents' => null, 'label' => 'Free shipping'],
        ];

        DB::transaction(function () use ($coupons) {
            Coupon::query()->delete();

            foreach ($coupons as $coupon) {
                Coupon::create($coupon + ['is_active' => true]);
            }
        });
    }
}
