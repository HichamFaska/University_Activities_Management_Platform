<?php

namespace App\Services;

use App\Models\User;

class StudentService {

    public function syncFiliere(User $user, ?int $filiereId): void {
        if ($user->isStudent() && $filiereId !== null) {
            $user->student()->updateOrCreate([], [
                'filiere_id' => $filiereId,
            ]);
        }
    }
}
