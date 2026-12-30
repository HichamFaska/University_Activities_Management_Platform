<?php

namespace App\Policies;

use App\Models\Reclamation;
use App\Models\User;

class ReclamationPolicy {

    public function viewAny(User $user): bool {
        return $user->can('reclamations.view')
            || $user->can('reclamations.view_all');
    }

    public function view(User $user, Reclamation $reclamation): bool {
        if ($user->can('reclamations.view_all')) {
            return true;
        }

        return $reclamation->isOwnedBy($user)
            && $user->can('reclamations.view');
    }

    public function create(User $user): bool {
        return $user->can('reclamations.create');
    }

    // Seul l'auteur modifie son texte, et uniquement avant la prise en charge.
    public function update(User $user, Reclamation $reclamation): bool {
        return $reclamation->isOwnedBy($user)
            && $reclamation->isPending()
            && $user->can('reclamations.update');
    }

    public function delete(User $user, Reclamation $reclamation): bool {
        if (! $user->can('reclamations.delete')) {
            return false;
        }

        if ($user->can('reclamations.view_all')) {
            return true;
        }

        return $reclamation->isOwnedBy($user) && $reclamation->isPending();
    }

    // Changement de statut.
    public function process(User $user, Reclamation $reclamation): bool {
        return $user->can('reclamations.process');
    }
}
