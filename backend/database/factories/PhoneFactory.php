<?php

namespace Database\Factories;

use App\Models\Phone;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Phone>
 */
class PhoneFactory extends Factory
{
    protected $model = Phone::class;

    public function definition(): array
    {
        $name = fake()->words(3, true);

        return [
            'name' => Str::title($name),
            'slug' => Str::slug($name).'-'.fake()->unique()->numerify('###'),
            'brand' => fake()->randomElement(['Samsung', 'Apple', 'Tecno', 'Infinix']),
            'condition' => fake()->randomElement(['new', 'refurbished']),
            'price_usd' => fake()->randomFloat(2, 80, 900),
            'storage_gb' => fake()->randomElement([64, 128, 256]),
            'color' => fake()->safeColorName(),
            'description' => fake()->sentence(),
            'image_url' => null,
            'featured' => false,
            'in_stock' => true,
        ];
    }
}
