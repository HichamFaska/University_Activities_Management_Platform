<?php

namespace Database\Seeders;

use App\Models\Filiere;
use App\Models\User;
use Illuminate\Database\Seeder;

class StudentSeeder extends Seeder {

    public function run(): void {
        $filiereIds = Filiere::pluck('id');

        if ($filiereIds->isEmpty()) {
            return;
        }

        User::query()
            ->where('is_student', true)
            ->doesntHave('student')
            ->get()
            ->each(function (User $user) use ($filiereIds) {
                $user->student()->create([
                    'filiere_id' => $filiereIds->random(),
                ]);
            });
    }
}
