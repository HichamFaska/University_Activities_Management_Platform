<?php

namespace Database\Seeders;

use App\Enums\UserRole;
use App\Models\Role;
use App\Models\ValidationStep;
use Illuminate\Database\Seeder;

class ValidationStepSeeder extends Seeder {

    public function run(): void {
        $steps = [
            [
                'order' => 1,
                'name' => 'Validation du parrain / de la marraine',
                'role' => UserRole::SPONSOR,
            ],
            [
                'order' => 2,
                'name' => 'Avis de l\'ADE',
                'role' => UserRole::ADE,
            ],
            [
                'order' => 3,
                'name' => 'Vérification du Responsable des activités para-universitaires',
                'role' => UserRole::EXTRACURRICULAR_MANAGER,
            ],
            [
                'order' => 4,
                'name' => 'Validation du Vice-directeur',
                'role' => UserRole::VICE_DIRECTOR,
            ],
            [
                'order' => 5,
                'name' => 'Validation de la Secrétaire générale',
                'role' => UserRole::GENERAL_SECRETARY,
            ],
        ];

        foreach ($steps as $step) {
            $role = Role::firstOrCreate([
                'name' => $step['role']->value,
            ]);

            ValidationStep::updateOrCreate(
                ['order' => $step['order']],
                [
                    'name' => $step['name'],
                    'role_id' => $role->id,
                    'is_active' => true,
                ],
            );
        }
    }
}
