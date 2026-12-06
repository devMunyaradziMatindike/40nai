<?php

namespace Database\Factories;

use App\Models\Plan;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Plan>
 */
class PlanFactory extends Factory
{
    protected $model = Plan::class;

    public function definition(): array
    {
        $name = fake()->word();

        return [
            'name' => Str::title($name),
            'slug' => Str::slug($name).'-'.fake()->unique()->numerify('##'),
            'price_usd' => fake()->randomFloat(2, 3, 50),
            'data_gb' => fake()->randomElement([3, 10, 15, 50, 100]),
            'validity_days' => 30,
            'minutes' => fake()->randomElement([100, 300, 1000]),
            'sms' => fake()->randomElement([100, 300, 1000]),
            'description' => fake()->sentence(),
            'popular' => false,
            'active' => true,
        ];
    }
}
