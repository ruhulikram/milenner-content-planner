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
        // Seed roles first
        $this->call(RoleSeeder::class);

        // Create admin user
        User::factory()->create([
            'name' => 'Admin User',
            'email' => 'admin@milenner.com',
            'password' => bcrypt('password'),
            'role_id' => 2, // Admin role
        ]);

        // Create regular user
        User::factory()->create([
            'name' => 'Test User',
            'email' => 'user@milenner.com',
            'password' => bcrypt('password'),
            'role_id' => 1, // User role
        ]);
    }
}
