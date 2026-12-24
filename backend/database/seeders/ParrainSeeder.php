<?php

namespace Database\Seeders;

use App\Enums\UserRole;
use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;

class ParrainSeeder extends Seeder {

    public function run(): void {
        $role = Role::query()->where('name', UserRole::SPONSOR->value)->firstOrFail();

        $parrains = [
            [
                'first_name' => 'Youssef',
                'last_name' => 'Alaoui',
                'email' => 'youssef.alaoui@example.com',
                'password' => 'password',
                'role_id' => $role->id,
                'is_active' => true,
                'is_student' => false,
                'email_verified_at' => now(),
            ],
            [
                'first_name' => 'Fatima Zahra',
                'last_name' => 'Bennani',
                'email' => 'fatima.bennani@example.com',
                'password' => 'password',
                'role_id' => $role->id,
                'is_active' => true,
                'is_student' => false,
                'email_verified_at' => now(),
            ],
            [
                'first_name' => 'Mohamed',
                'last_name' => 'El Idrissi',
                'email' => 'mohamed.elidrissi@example.com',
                'password' => 'password',
                'role_id' => $role->id,
                'is_active' => true,
                'is_student' => false,
                'email_verified_at' => now(),
            ],
            [
                'first_name' => 'Salma',
                'last_name' => 'Amrani',
                'email' => 'salma.amrani@example.com',
                'password' => 'password',
                'role_id' => $role->id,
                'is_active' => true,
                'is_student' => false,
                'email_verified_at' => now(),
            ],
            [
                'first_name' => 'Omar',
                'last_name' => 'Tazi',
                'email' => 'omar.tazi@example.com',
                'password' => 'password',
                'role_id' => $role->id,
                'is_active' => true,
                'is_student' => false,
                'email_verified_at' => now(),
            ],
            [
                'first_name' => 'Khadija',
                'last_name' => 'Berrada',
                'email' => 'khadija.berrada@example.com',
                'password' => 'password',
                'role_id' => $role->id,
                'is_active' => true,
                'is_student' => false,
                'email_verified_at' => now(),
            ],
            [
                'first_name' => 'Hamza',
                'last_name' => 'Benjelloun',
                'email' => 'hamza.benjelloun@example.com',
                'password' => 'password',
                'role_id' => $role->id,
                'is_active' => true,
                'is_student' => false,
                'email_verified_at' => now(),
            ],
            [
                'first_name' => 'Nour',
                'last_name' => 'Chraibi',
                'email' => 'nour.chraibi@example.com',
                'password' => 'password',
                'role_id' => $role->id,
                'is_active' => true,
                'is_student' => false,
                'email_verified_at' => now(),
            ],
            [
                'first_name' => 'Mehdi',
                'last_name' => 'Lahlou',
                'email' => 'mehdi.lahlou@example.com',
                'password' => 'password',
                'role_id' => $role->id,
                'is_active' => true,
                'is_student' => false,
                'email_verified_at' => now(),
            ],
            [
                'first_name' => 'Imane',
                'last_name' => 'Ait Ali',
                'email' => 'imane.aitali@example.com',
                'password' => 'password',
                'role_id' => $role->id,
                'is_active' => true,
                'is_student' => false,
                'email_verified_at' => now(),
            ],
            [
                'first_name' => 'Rachid',
                'last_name' => 'El Fassi',
                'email' => 'rachid.elfassi@example.com',
                'password' => 'password',
                'role_id' => $role->id,
                'is_active' => true,
                'is_student' => false,
                'email_verified_at' => now(),
            ],
        ];

        foreach ($parrains as $parrain) {
            User::create($parrain);
        }
    }
}
