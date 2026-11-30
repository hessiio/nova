<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProductSeeder extends Seeder
{
    /**
     * Seed the Nova catalog.
     */
    public function run(): void
    {
        $categories = Category::pluck('id', 'slug');

        DB::transaction(function () use ($categories) {
            Product::query()->delete();

            foreach ($this->products() as $product) {
                $category = $product['category'];
                unset($product['category']);

                // Stand-in photo
                $product['image_url'] ??= "https://picsum.photos/seed/{$product['slug']}/800/800";

                Product::create($product + ['category_id' => $categories[$category]]);
            }
        });
    }

    /**
     * @return list<array<string, mixed>>
     */
    private function products(): array
    {
        return [
            [
                'category' => 'audio',
                'slug' => 'aurora-wireless-headphones',
                'name' => 'Aurora Wireless Headphones',
                'description' => 'Adaptive noise cancelling, 40-hour battery and memory-foam cushions tuned for all-day comfort.',
                'features' => [
                    'Hybrid ANC with transparency mode',
                    '40h playback, 5min quick charge',
                    'Multipoint Bluetooth 5.3',
                    'Replaceable ear cushions',
                ],
                'emoji' => '🎧',
                'hue' => 250,
                'price_cents' => 14999,
                'compare_at_cents' => 19999,
                'rating' => 4.8,
                'reviews_count' => 1284,
                'stock' => 24,
                'is_featured' => true,
                'released_at' => now()->subDays(1),
            ],
            [
                'category' => 'audio',
                'slug' => 'pulse-earbuds-pro',
                'name' => 'Pulse Earbuds Pro',
                'description' => 'Tiny earbuds with big sound. IPX5 sweat resistance and a pocketable charging case.',
                'features' => [
                    '6h + 24h with case',
                    'IPX5 water resistant',
                    'Touch controls',
                    'USB-C & wireless charging',
                ],
                'emoji' => '🎵',
                'hue' => 200,
                'price_cents' => 8999,
                'compare_at_cents' => 11900,
                'rating' => 4.6,
                'reviews_count' => 842,
                'stock' => 41,
                'is_featured' => true,
                'released_at' => now()->subDays(2),
            ],
            [
                'category' => 'audio',
                'slug' => 'echo-bluetooth-speaker',
                'name' => 'Echo Bluetooth Speaker',
                'description' => '360° sound in a compact, fabric-wrapped body that fits any shelf or backpack pocket.',
                'features' => [
                    '360° omnidirectional audio',
                    '16h battery life',
                    'IP67 dust & waterproof',
                    'Stereo pairing',
                ],
                'emoji' => '🔊',
                'hue' => 320,
                'price_cents' => 5999,
                'compare_at_cents' => null,
                'rating' => 4.4,
                'reviews_count' => 517,
                'stock' => 63,
                'is_featured' => false,
                'released_at' => now()->subDays(8),
            ],
            [
                'category' => 'wearables',
                'slug' => 'nova-smartwatch-s2',
                'name' => 'Nova Smartwatch S2',
                'description' => 'A gorgeous always-on AMOLED display, 7-day battery and clinical-grade health tracking.',
                'features' => [
                    'Always-on AMOLED display',
                    '7-day battery life',
                    'SpO₂ & sleep tracking',
                    '5ATM water resistance',
                ],
                'emoji' => '⌚',
                'hue' => 170,
                'price_cents' => 21900,
                'compare_at_cents' => 24900,
                'rating' => 4.7,
                'reviews_count' => 962,
                'stock' => 18,
                'is_featured' => true,
                'released_at' => now()->subDays(3),
            ],
            [
                'category' => 'wearables',
                'slug' => 'vitality-fitness-band',
                'name' => 'Vitality Fitness Band',
                'description' => 'An ultra-light band that tracks steps, heart rate and sleep without getting in the way.',
                'features' => [
                    '14-day battery life',
                    'Continuous heart rate',
                    'Sleep stage tracking',
                    'Swim-proof design',
                ],
                'emoji' => '🎽',
                'hue' => 145,
                'price_cents' => 4999,
                'compare_at_cents' => null,
                'rating' => 4.2,
                'reviews_count' => 388,
                'stock' => 87,
                'is_featured' => false,
                'released_at' => now()->subDays(11),
            ],
            [
                'category' => 'wearables',
                'slug' => 'lumen-ring-tracker',
                'name' => 'Lumen Ring Tracker',
                'description' => 'Sleep and recovery tracking in a titanium ring you\'ll forget you\'re wearing.',
                'features' => [
                    'Titanium shell, 4g',
                    '5-day battery',
                    'Sleep & recovery scores',
                    'Waterproof to 100m',
                ],
                'emoji' => '💍',
                'hue' => 280,
                'price_cents' => 12900,
                'compare_at_cents' => null,
                'rating' => 4.5,
                'reviews_count' => 214,
                'stock' => 12,
                'is_featured' => true,
                'released_at' => now()->subDays(4),
            ],
            [
                'category' => 'home',
                'slug' => 'halo-desk-lamp',
                'name' => 'Halo Desk Lamp',
                'description' => 'Flicker-free, full-spectrum light with stepless dimming and a built-in USB-C charger.',
                'features' => [
                    'Flicker-free, CRI 95+',
                    'Stepless dimming & warmth',
                    'USB-C pass-through',
                    'Aluminium arm',
                ],
                'emoji' => '💡',
                'hue' => 45,
                'price_cents' => 7900,
                'compare_at_cents' => 9500,
                'rating' => 4.6,
                'reviews_count' => 421,
                'stock' => 35,
                'is_featured' => true,
                'released_at' => now()->subDays(6),
            ],
            [
                'category' => 'home',
                'slug' => 'terra-ceramic-mug-set',
                'name' => 'Terra Ceramic Mug Set',
                'description' => 'Four hand-glazed stoneware mugs. Each one is a little different — that\'s the point.',
                'features' => [
                    'Set of 4 mugs',
                    'Reactive glaze finish',
                    'Dishwasher safe',
                    '350ml capacity',
                ],
                'emoji' => '☕',
                'hue' => 20,
                'price_cents' => 3400,
                'compare_at_cents' => null,
                'rating' => 4.9,
                'reviews_count' => 756,
                'stock' => 120,
                'is_featured' => false,
                'released_at' => now()->subDays(9),
            ],
            [
                'category' => 'home',
                'slug' => 'zen-aroma-diffuser',
                'name' => 'Zen Aroma Diffuser',
                'description' => 'Whisper-quiet ultrasonic diffusion with a warm, dimmable ambient light.',
                'features' => [
                    '300ml tank, 10h runtime',
                    'Ultra-quiet <25dB',
                    'Auto shut-off',
                    '7 ambient light tones',
                ],
                'emoji' => '🌿',
                'hue' => 120,
                'price_cents' => 4500,
                'compare_at_cents' => null,
                'rating' => 4.3,
                'reviews_count' => 267,
                'stock' => 54,
                'is_featured' => false,
                'released_at' => now()->subDays(12),
            ],
            [
                'category' => 'home',
                'slug' => 'nimbus-air-purifier',
                'name' => 'Nimbus Air Purifier',
                'description' => 'True HEPA-13 filtration for rooms up to 60m², with a sleep mode you can\'t hear.',
                'features' => [
                    'HEPA-13 + carbon filter',
                    'Covers up to 60m²',
                    '22dB sleep mode',
                    'Filter life indicator',
                ],
                'emoji' => '🌬️',
                'hue' => 195,
                'price_cents' => 18900,
                'compare_at_cents' => 22900,
                'rating' => 4.7,
                'reviews_count' => 634,
                'stock' => 9,
                'is_featured' => true,
                'released_at' => now()->subDays(5),
            ],
            [
                'category' => 'accessories',
                'slug' => 'vector-laptop-stand',
                'name' => 'Vector Laptop Stand',
                'description' => 'Aerospace aluminium, six height positions, and a hinge that actually stays put.',
                'features' => [
                    'CNC aluminium build',
                    '6 height positions',
                    'Folds flat for travel',
                    'Supports up to 8kg',
                ],
                'emoji' => '💻',
                'hue' => 220,
                'price_cents' => 6400,
                'compare_at_cents' => null,
                'rating' => 4.5,
                'reviews_count' => 302,
                'stock' => 48,
                'is_featured' => false,
                'released_at' => now()->subDays(7),
            ],
            [
                'category' => 'accessories',
                'slug' => 'anchor-usb-c-hub',
                'name' => 'Anchor USB-C Hub',
                'description' => 'Seven ports, one cable. 4K HDMI, 100W passthrough charging and a card reader.',
                'features' => [
                    '4K@60Hz HDMI',
                    '100W PD passthrough',
                    'SD & microSD reader',
                    'Machined aluminium',
                ],
                'emoji' => '🔌',
                'hue' => 265,
                'price_cents' => 3999,
                'compare_at_cents' => 4999,
                'rating' => 4.4,
                'reviews_count' => 1187,
                'stock' => 96,
                'is_featured' => false,
                'released_at' => now()->subDays(10),
            ],
            [
                'category' => 'accessories',
                'slug' => 'meridian-backpack',
                'name' => 'Meridian Backpack',
                'description' => 'A weatherproof 22L daypack with a suspended laptop sleeve and hidden security pocket.',
                'features' => [
                    '22L weatherproof shell',
                    'Fits 16" laptops',
                    'Luggage pass-through',
                    'Lifetime warranty',
                ],
                'emoji' => '🎒',
                'hue' => 160,
                'price_cents' => 11900,
                'compare_at_cents' => null,
                'rating' => 4.8,
                'reviews_count' => 489,
                'stock' => 27,
                'is_featured' => true,
                'released_at' => now()->subDays(14),
            ],
            [
                'category' => 'accessories',
                'slug' => 'orbit-wireless-charger',
                'name' => 'Orbit Wireless Charger',
                'description' => 'A 15W magnetic charging pad with a braided cable and a satisfying snap.',
                'features' => [
                    '15W magnetic fast charge',
                    'Braided 1.5m cable',
                    'Overheat protection',
                    'Case-friendly',
                ],
                'emoji' => '🔋',
                'hue' => 310,
                'price_cents' => 2999,
                'compare_at_cents' => 3900,
                'rating' => 4.1,
                'reviews_count' => 923,
                'stock' => 150,
                'is_featured' => false,
                'released_at' => now()->subDays(13),
            ],
            [
                'category' => 'accessories',
                'slug' => 'slate-mechanical-keyboard',
                'name' => 'Slate Mechanical Keyboard',
                'description' => 'Hot-swappable switches, gasket mounting and a sound profile that\'s genuinely lovely.',
                'features' => [
                    'Hot-swap switches',
                    'Gasket mount design',
                    'Bluetooth + USB-C',
                    'Per-key RGB',
                ],
                'emoji' => '⌨️',
                'hue' => 235,
                'price_cents' => 13900,
                'compare_at_cents' => 16900,
                'rating' => 4.7,
                'reviews_count' => 576,
                'stock' => 22,
                'is_featured' => true,
                'released_at' => now()->subDays(15),
            ],
            [
                'category' => 'accessories',
                'slug' => 'glide-ergonomic-mouse',
                'name' => 'Glide Ergonomic Mouse',
                'description' => 'A sculpted vertical mouse that takes the pressure off your wrist during long sessions.',
                'features' => [
                    '57° vertical grip',
                    '4000 DPI sensor',
                    'Silent switches',
                    '70-day battery',
                ],
                'emoji' => '🖱️',
                'hue' => 185,
                'price_cents' => 4900,
                'compare_at_cents' => null,
                'rating' => 4.3,
                'reviews_count' => 341,
                'stock' => 64,
                'is_featured' => false,
                'released_at' => now()->subDays(16),
            ],
        ];
    }
}
