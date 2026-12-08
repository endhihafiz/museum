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
        // Create admin account for testing
        User::updateOrCreate(
            ['email' => 'admin@museum.com'],
            [
                'name' => 'Admin Museum',
                'password' => bcrypt('Admin123.'),
                'role' => 'admin',
            ]
        );

        // Create petugas account for testing
        User::updateOrCreate(
            ['email' => 'petugas@museum.com'],
            [
                'name' => 'Petugas Museum',
                'password' => bcrypt('Petugas123.'),
                'role' => 'petugas',
            ]
        );
    }
}
