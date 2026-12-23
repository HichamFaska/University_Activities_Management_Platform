<?php

namespace App\Policies;

use App\Models\Filiere;
use App\Models\User;

class FilierePolicy {

    public function viewAny(User $user): bool {
        return $user->can('filieres.view');
    }

    public function view(User $user, Filiere $filiere): bool {
        return $user->can('filieres.view');
    }

    public function create(User $user): bool {
        return $user->can('filieres.create');
    }

    public function update(User $user, Filiere $filiere): bool {
        return $user->can('filieres.update');
    }

    public function delete(User $user, Filiere $filiere): bool {
        return $user->can('filieres.delete');
    }
}
