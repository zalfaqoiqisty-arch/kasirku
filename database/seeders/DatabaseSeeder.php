<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        // User login default: user@gmail.com / user123
        User::factory()->create([
            'name'     => 'User Kasir',
            'email'    => 'user@gmail.com',
            'password' => bcrypt('user123'),
        ]);

        // Admin login default: admin@gmail.com / admin123
        User::factory()->create([
            'name'     => 'Admin',
            'email'    => 'admin@gmail.com',
            'password' => bcrypt('admin123'),
        ]);


    }
}
