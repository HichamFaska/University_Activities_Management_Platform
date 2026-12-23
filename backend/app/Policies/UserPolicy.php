<?php

namespace App\Policies;

use App\Models\User;

class UserPolicy {

    public function viewAny(User $user): bool {
        return $user->can('users.view_all');
    }

    public function view(User $user, User $target): bool {
        return $user->can('users.view');
    }

    public function create(User $user): bool {
        return $user->can('users.create');
    }

    public function update(User $user, User $target): bool {
        return $user->can('users.update');
    }

    public function delete(User $user, User $target): bool {
        if ($user->is($target)) {
            return false;
        }

        return $user->can('users.delete');
    }

    public function block(User $user, User $target): bool {
        if ($user->is($target)) {
            return false;
        }

        return $user->can('users.block');
    }

    public function unblock(User $user, User $target): bool {
        if ($user->is($target)) {
            return false;
        }

        return $user->can('users.unblock');
    }

    public function assignRoles(User $user, User $target): bool {
        if ($user->is($target)) {
            return false;
        }

        return $user->can('users.assign_roles');
    }

    public function restore(User $user, User $target): bool {
        return $user->can('users.delete');
    }

    public function forceDelete(User $user, User $target): bool {
        if ($user->is($target)) {
            return false;
        }

        return $user->can('users.delete');
    }
}
