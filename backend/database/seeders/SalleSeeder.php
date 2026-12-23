<?php

namespace Database\Seeders;

use App\Enums\SalleType;
use App\Models\Salle;
use Illuminate\Database\Seeder;

class SalleSeeder extends Seeder {

    public function run(): void {
        $salles = [
            [
                'name' => 'Amphithéâtre A',
                'code' => 'AMPHI-A',
                'type' => SalleType::AMPHI->value,
                'capacity' => 250,
                'location' => 'Bâtiment central, 1er étage',
                'description' => 'Amphithéâtre équipé d’un vidéoprojecteur et d’un système de sonorisation.',
                'is_available' => true,
            ],
            [
                'name' => 'Salle de cours 101',
                'code' => 'S101',
                'type' => SalleType::SALLE_COURS->value,
                'capacity' => 40,
                'location' => 'Bâtiment A, rez-de-chaussée',
                'description' => 'Salle de cours standard avec tableau blanc.',
                'is_available' => true,
            ],
            [
                'name' => 'Salle de conférence B',
                'code' => 'CONF-B',
                'type' => SalleType::SALLE_CONFERENCE->value,
                'capacity' => 120,
                'location' => 'Bâtiment B, 2e étage',
                'description' => 'Salle de conférence équipée d’un écran de projection.',
                'is_available' => true,
            ],
            [
                'name' => 'Laboratoire Informatique',
                'code' => 'LAB-INFO',
                'type' => SalleType::LABORATOIRE->value,
                'capacity' => 30,
                'location' => 'Bâtiment B, 2e étage',
                'description' => 'Postes informatiques connectés au réseau de l’établissement.',
                'is_available' => true,
            ],
            [
                'name' => 'Laboratoire Électronique',
                'code' => 'LAB-ELEC',
                'type' => SalleType::LABORATOIRE->value,
                'capacity' => 25,
                'location' => 'Bâtiment C, 1er étage',
                'description' => 'Équipements de mesure et d’expérimentation électronique.',
                'is_available' => false,
            ],
            [
                'name' => 'Terrain de sport',
                'code' => 'ESPACE-SPORT',
                'type' => SalleType::ESPACE->value,
                'capacity' => null,
                'location' => 'Extérieur, côté campus',
                'description' => 'Espace extérieur réservable pour les activités sportives.',
                'is_available' => true,
            ],
            [
                'name' => 'Amphithéâtre B',
                'code' => 'AMPHI-B',
                'type' => SalleType::AMPHI->value,
                'capacity' => 180,
                'location' => 'Bâtiment central, 2e étage',
                'description' => 'Amphithéâtre spacieux adapté aux cours magistraux et conférences.',
                'is_available' => true,
            ],
            [
                'name' => 'Salle de cours 102',
                'code' => 'S102',
                'type' => SalleType::SALLE_COURS->value,
                'capacity' => 35,
                'location' => 'Bâtiment A, 1er étage',
                'description' => 'Salle de cours équipée d’un tableau interactif.',
                'is_available' => true,
            ],
            [
                'name' => 'Salle de cours 201',
                'code' => 'S201',
                'type' => SalleType::SALLE_COURS->value,
                'capacity' => 45,
                'location' => 'Bâtiment A, 2e étage',
                'description' => 'Salle de cours lumineuse avec mobilier modulable.',
                'is_available' => false,
            ],
            [
                'name' => 'Salle de conférence C',
                'code' => 'CONF-C',
                'type' => SalleType::SALLE_CONFERENCE->value,
                'capacity' => 80,
                'location' => 'Bâtiment C, rez-de-chaussée',
                'description' => 'Salle de conférence avec sonorisation et micro sans fil.',
                'is_available' => true,
            ],
            [
                'name' => 'Laboratoire Réseaux',
                'code' => 'LAB-RESEAU',
                'type' => SalleType::LABORATOIRE->value,
                'capacity' => 20,
                'location' => 'Bâtiment B, 3e étage',
                'description' => 'Équipements réseau, routeurs et commutateurs pour les travaux pratiques.',
                'is_available' => true,
            ],
            [
                'name' => 'Espace événementiel',
                'code' => 'ESPACE-EVENT',
                'type' => SalleType::ESPACE->value,
                'capacity' => 300,
                'location' => 'Hall principal',
                'description' => 'Espace modulable pour les événements, expositions et cérémonies.',
                'is_available' => true,
            ],
        ];

        foreach ($salles as $salle) {
            $model = Salle::withTrashed()->firstOrNew(['code' => $salle['code']]);
            $model->fill($salle);
            $model->deleted_at = null;
            $model->save();
        }
    }
}
