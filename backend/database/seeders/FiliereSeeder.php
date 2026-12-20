<?php

namespace Database\Seeders;

use App\Models\Filiere;
use Illuminate\Database\Seeder;

class FiliereSeeder extends Seeder {

    public function run(): void {
        $filieres = [
            ['code' => 'GLSID', 'name' => 'Génie du Logiciel et des Systèmes Informatiques Distribués'],
            ['code' => 'BDCC',  'name' => 'Ingénierie Informatique : Big Data et Cloud Computing'],
            ['code' => 'CCN',   'name' => 'Ingénierie Informatique : Cybersécurité et Confiance Numérique'],
            ['code' => 'GIL',   'name' => 'Génie Industriel et Logistique'],
            ['code' => 'GMSI',  'name' => 'Génie Mécanique des Systèmes Industriels'],
            ['code' => 'GECSI', 'name' => 'Génie Électrique et Contrôle des Systèmes Industriels'],
        ];

        foreach ($filieres as $filiere) {
            Filiere::updateOrCreate(['code' => $filiere['code']], $filiere);
        }
    }
}