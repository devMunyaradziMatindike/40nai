<?php

namespace Database\Seeders;

use App\Models\Plan;
use Illuminate\Database\Seeder;

class PlanSeeder extends Seeder
{
    public function run(): void
    {
        $plans = [
            [
                'name' => 'Starter',
                'slug' => 'starter',
                'price_usd' => 5.00,
                'data_gb' => 3,
                'validity_days' => 30,
                'minutes' => 100,
                'sms' => 100,
                'description' => 'Light use — chat, maps, and the odd call.',
                'popular' => false,
                'active' => true,
            ],
            [
                'name' => 'Go',
                'slug' => 'go',
                'price_usd' => 12.00,
                'data_gb' => 15,
                'validity_days' => 30,
                'minutes' => 300,
                'sms' => 300,
                'description' => 'The sweet spot for most Zimbabweans — data that lasts.',
                'popular' => true,
                'active' => true,
            ],
            [
                'name' => 'Unlimited Lite',
                'slug' => 'unlimited-lite',
                'price_usd' => 25.00,
                'data_gb' => 50,
                'validity_days' => 30,
                'minutes' => 1000,
                'sms' => 1000,
                'description' => 'Stream, scroll, and stay online without watching the meter.',
                'popular' => false,
                'active' => true,
            ],
            [
                'name' => 'Biz Bundle',
                'slug' => 'biz-bundle',
                'price_usd' => 40.00,
                'data_gb' => 100,
                'validity_days' => 30,
                'minutes' => 2000,
                'sms' => 2000,
                'description' => 'For hustlers and small teams who live on their phones.',
                'popular' => false,
                'active' => true,
            ],
        ];

        foreach ($plans as $plan) {
            Plan::query()->updateOrCreate(['slug' => $plan['slug']], $plan);
        }
    }
}
