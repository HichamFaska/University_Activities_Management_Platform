<?php

namespace Database\Seeders;

use App\Models\Position;
use Illuminate\Database\Seeder;

class PositionSeeder extends Seeder {

    public function run(): void {
        $positions = [
            [
                'name' => 'Président',
                'description' => 'Responsable du club et de son bureau.',
            ],
            [
                'name' => 'Vice-président',
                'description' => 'Assiste le président et le remplace en son absence.',
            ],
            [
                'name' => 'Secrétaire',
                'description' => 'Gère les adhésions et le secrétariat du club.',
            ],
            [
                'name' => 'Trésorier',
                'description' => 'Gère les finances et les réservations du club.',
            ],
        ];

        foreach ($positions as $position) {
            Position::firstOrCreate(
                ['name' => $position['name']],
                ['description' => $position['description']],
            );
        }
    }
}
