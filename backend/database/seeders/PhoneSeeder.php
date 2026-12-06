<?php

namespace Database\Seeders;

use App\Models\Phone;
use Illuminate\Database\Seeder;

class PhoneSeeder extends Seeder
{
    public function run(): void
    {
        $phones = [
            [
                'name' => 'Samsung Galaxy S26 Ultra',
                'slug' => 'samsung-galaxy-s26-ultra',
                'brand' => 'Samsung',
                'condition' => 'new',
                'price_usd' => 1299.00,
                'storage_gb' => 512,
                'color' => 'Lavender',
                'description' => 'Flagship Samsung Ultra — S Pen, pro cameras, and all-day power. Top pick for Zimbabwe creators and hustlers.',
                'image_url' => '/phones/samsung-s26-ultra.png',
                'featured' => true,
                'in_stock' => true,
            ],
            [
                'name' => 'iPhone 18 Pro Max',
                'slug' => 'iphone-18-pro-max',
                'brand' => 'Apple',
                'condition' => 'new',
                'price_usd' => 1399.00,
                'storage_gb' => 256,
                'color' => 'Natural',
                'description' => 'Apple’s biggest Pro Max — cinema video, long battery, and the screen people ask for.',
                'image_url' => '/phones/iphone-18-pro-max.png',
                'featured' => true,
                'in_stock' => true,
            ],
            [
                'name' => 'iPhone 18 Pro Max',
                'slug' => 'iphone-18-pro-max-black',
                'brand' => 'Apple',
                'condition' => 'new',
                'price_usd' => 1399.00,
                'storage_gb' => 512,
                'color' => 'Black',
                'description' => 'iPhone 18 Pro Max in black. Same flagship power, darker finish.',
                'image_url' => '/phones/iphone-18-pro-max-black.png',
                'featured' => true,
                'in_stock' => true,
            ],
            [
                'name' => 'iPhone 17 Pro Max',
                'slug' => 'iphone-17-pro-max',
                'brand' => 'Apple',
                'condition' => 'new',
                'price_usd' => 1199.00,
                'storage_gb' => 256,
                'color' => 'Deep Blue',
                'description' => 'Previous-gen Pro Max — still blistering fast, fairer price than the 18.',
                'image_url' => '/phones/iphone17pm.png',
                'featured' => true,
                'in_stock' => true,
            ],
            [
                'name' => 'Samsung Galaxy S25 Ultra',
                'slug' => 'samsung-galaxy-s25-ultra',
                'brand' => 'Samsung',
                'condition' => 'new',
                'price_usd' => 999.00,
                'storage_gb' => 256,
                'color' => 'Titanium Silver Blue',
                'description' => 'Last year’s Ultra — still a beast for camera and multitasking.',
                'image_url' => '/phones/s25u.png',
                'featured' => false,
                'in_stock' => true,
            ],
            [
                'name' => 'iPhone 16 Pro Max',
                'slug' => 'iphone-16-pro-max',
                'brand' => 'Apple',
                'condition' => 'refurbished',
                'price_usd' => 899.00,
                'storage_gb' => 256,
                'color' => 'Natural Titanium',
                'description' => 'Like-new 16 Pro Max. Battery checked. Ready to use.',
                'image_url' => '/phones/iphone16pm.png',
                'featured' => false,
                'in_stock' => true,
            ],
            [
                'name' => 'iPhone 17 Pro Max Cosmic Orange',
                'slug' => 'iphone-17-pro-max-orange',
                'brand' => 'Apple',
                'condition' => 'new',
                'price_usd' => 1199.00,
                'storage_gb' => 256,
                'color' => 'Cosmic Orange',
                'description' => 'Stand-out Cosmic Orange Pro Max — same flagship guts, louder finish.',
                'image_url' => '/phones/iphone17pm-orange.png',
                'featured' => false,
                'in_stock' => true,
            ],
            [
                'name' => 'Samsung Galaxy S26 Ultra + Buds4 Pro',
                'slug' => 'samsung-s26-ultra-buds-bundle',
                'brand' => 'Samsung',
                'condition' => 'new',
                'price_usd' => 1449.00,
                'storage_gb' => 512,
                'color' => 'Bundle',
                'description' => 'S26 Ultra with Galaxy Buds4 Pro — phone and earbuds, one checkout.',
                'image_url' => '/phones/samsung-s26-ultra-buds.png',
                'featured' => false,
                'in_stock' => true,
            ],
        ];

        foreach ($phones as $phone) {
            Phone::query()->updateOrCreate(['slug' => $phone['slug']], $phone);
        }
    }
}
