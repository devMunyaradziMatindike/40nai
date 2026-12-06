<?php

namespace Database\Seeders;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        User::query()->updateOrCreate(
            ['email' => 'admin@4onai.com'],
            [
                'name' => '4onai Superadmin',
                'password' => 'password',
                'role' => UserRole::Superadmin,
            ],
        );

        User::query()->updateOrCreate(
            ['email' => 'admin.staff@4onai.com'],
            [
                'name' => '4onai Admin',
                'password' => 'password',
                'role' => UserRole::Admin,
            ],
        );

        User::query()->updateOrCreate(
            ['email' => 'sales@4onai.com'],
            [
                'name' => '4onai Salesperson',
                'password' => 'password',
                'role' => UserRole::Salesperson,
            ],
        );

        $this->call([
            PhoneSeeder::class,
            CategorySeeder::class,
            PlanSeeder::class,
            FinanceSeeder::class,
        ]);
    }
}
