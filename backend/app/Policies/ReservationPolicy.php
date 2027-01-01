<?php

namespace App\Policies;

use App\Models\Activity;
use App\Models\Reservation;
use App\Models\User;

class ReservationPolicy {

    public function viewAny(User $user): bool {
        return $user->can('reservations.view');
    }

    public function viewValidation(User $user): bool {
        return $user->can('reservations.approve') || $user->can('reservations.reject');
    }

    public function view(User $user, Reservation $reservation): bool {
        if ($reservation->isRequestedBy($user)) {
            return true;
        }

        if ($reservation->isApproved()) {
            return $user->can('reservations.view');
        }

        if ($reservation->hasValidatedActivity()
            && ($user->can('reservations.approve') || $user->can('reservations.reject'))) {
            return true;
        }

        return false;
    }

    public function create(User $user, ?Activity $activity = null): bool {
        if ($activity === null) {
            return $user->can('reservations.create');
        }

        return $activity->user_id === $user->id && $user->can('reservations.create');
    }

    public function update(User $user, Reservation $reservation): bool {
        if (! $reservation->isPending()) {
            return false;
        }

        if ($reservation->isRequestedBy($user) && $user->can('reservations.update')) {
            return true;
        }

        return $reservation->hasValidatedActivity()
            && $user->can('reservations.approve');
    }

    public function cancel(User $user, Reservation $reservation): bool {
        if (! $reservation->isPending() && ! $reservation->isApproved()) {
            return false;
        }

        if ($reservation->isRequestedBy($user)) {
            return true;
        }

        return $user->can('reservations.approve');
    }

    public function approve(User $user, Reservation $reservation): bool {
        return $reservation->isPending()
            && $reservation->hasValidatedActivity()
            && $user->can('reservations.approve');
    }

    public function reject(User $user, Reservation $reservation): bool {
        return $reservation->isPending()
            && $reservation->hasValidatedActivity()
            && $user->can('reservations.reject');
    }
}
