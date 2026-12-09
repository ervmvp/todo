<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        User::factory()->create([
            'name' => 'User',
            'email' => 'user@example.com',
            'password' => 'User'
        ]);
        User::factory()->create([
            'name' => 'Admin',
            'email' => 'Admin@example.com',
            'password' => 'Admin'
        ]);
        User::factory()->create([
            'name' => 'VIP user',
            'email' => 'Vip@example.com',
            'password' => 'VIP'
        ]);
    }
}
