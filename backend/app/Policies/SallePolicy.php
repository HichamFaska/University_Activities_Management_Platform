<?php

namespace App\Policies;

use App\Models\Salle;
use App\Models\User;

class SallePolicy {

    public function viewAny(User $user): bool {
        return $user->can('salles.view');
    }

    public function view(User $user, Salle $salle): bool {
        return $user->can('salles.view');
    }

    public function create(User $user): bool {
        return $user->can('salles.create');
    }

    public function update(User $user, Salle $salle): bool {
        return $user->can('salles.update');
    }

    public function delete(User $user, Salle $salle): bool {
        return $user->can('salles.delete');
    }
}
