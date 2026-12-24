<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder {

    public function run(): void {
        $this->call([
            RoleSeeder::class,
            PermissionSeeder::class,
            RolePermissionSeeder::class,
            PositionSeeder::class,
            PositionPermissionSeeder::class,
            FiliereSeeder::class,
            SalleSeeder::class,
            UserSeeder::class,
            ParrainSeeder::class,
            StudentSeeder::class,
            ClubSeeder::class,
            ValidationStepSeeder::class,
        ]);
    }
}
