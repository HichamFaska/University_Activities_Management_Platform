<?php

namespace App\Policies;

use App\Models\User;
use App\Models\UserInvitation;

class UserInvitationPolicy {

    public function create(User $user): bool {
        return $user->can('invitations.create');
    }

    public function revoke(User $user, UserInvitation $invitation): bool {
        return $user->can('invitations.create');
    }
}
