<?php

namespace Database\Seeders;

use App\Models\Accessory;
use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Headphones & buds',
                'slug' => 'headphones',
                'description' => 'Wireless earbuds and over-ears that pair with any phone.',
                'sort_order' => 1,
                'accessories' => [
                    [
                        'name' => 'Wireless earbuds',
                        'slug' => 'wireless-earbuds',
                        'brand' => 'Generic',
                        'price_usd' => 29.00,
                        'description' => 'Everyday buds with a charging case.',
                    ],
                    [
                        'name' => 'Over-ear headphones',
                        'slug' => 'over-ear-headphones',
                        'brand' => 'Generic',
                        'price_usd' => 49.00,
                        'description' => 'Comfortable cans for calls and music.',
                    ],
                ],
            ],
            [
                'name' => 'Shatter glass',
                'slug' => 'glass',
                'description' => 'Tempered screen protectors that take the hit so your display does not.',
                'sort_order' => 2,
                'accessories' => [
                    [
                        'name' => 'Tempered glass (universal)',
                        'slug' => 'tempered-glass-universal',
                        'brand' => null,
                        'price_usd' => 8.00,
                        'description' => 'Clear shatter glass for popular phone sizes.',
                    ],
                ],
            ],
            [
                'name' => 'Battery replacements',
                'slug' => 'batteries',
                'description' => 'Fresh cells for tired handsets — fitted or ready to install.',
                'sort_order' => 3,
                'accessories' => [
                    [
                        'name' => 'Phone battery replacement',
                        'slug' => 'phone-battery-replacement',
                        'brand' => null,
                        'price_usd' => 25.00,
                        'description' => 'Replacement cell for common Android and iPhone models.',
                    ],
                ],
            ],
            [
                'name' => 'More gear',
                'slug' => 'more',
                'description' => 'Chargers, cables and everyday bits that keep you going.',
                'sort_order' => 4,
                'accessories' => [
                    [
                        'name' => 'USB-C fast charger',
                        'slug' => 'usb-c-fast-charger',
                        'brand' => null,
                        'price_usd' => 15.00,
                        'description' => 'Wall charger with a USB-C cable.',
                    ],
                ],
            ],
        ];

        foreach ($categories as $data) {
            $items = $data['accessories'];
            unset($data['accessories']);

            $category = Category::query()->updateOrCreate(
                ['slug' => $data['slug']],
                [...$data, 'active' => true],
            );

            foreach ($items as $item) {
                Accessory::query()->updateOrCreate(
                    ['slug' => $item['slug']],
                    [
                        ...$item,
                        'category_id' => $category->id,
                        'featured' => false,
                        'in_stock' => true,
                    ],
                );
            }
        }
    }
}
