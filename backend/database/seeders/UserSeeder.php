<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1 Admin User
        User::factory()->admin()->create(
            [ 'first_name' => 'App',
             'last_name' => 'Admin',
              'email' => 'admin@example.com',
            ]
        );

        // Valid Users
        User::factory()->count(100)->create();

        // Invalid Users
        User::factory()->count(20)->blocked()->create();
    }
}
