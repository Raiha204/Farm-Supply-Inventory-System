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
        User::factory()->create([
            'name' => 'Admin User',
            'email' => 'admin@farm.local',
            'role' => User::ROLE_ADMIN,
        ]);

        User::factory()->create([
            'name' => 'Staff User',
            'email' => 'staff@farm.local',
            'role' => User::ROLE_STAFF,
        ]);
    }
}
