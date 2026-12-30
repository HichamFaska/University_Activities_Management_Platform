<?php

namespace App\Policies;

use App\Models\Reservation;
use App\Models\User;

class ReservationPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->can('reservations.view');
    }

    public function view(User $user, Reservation $reservation): bool
    {
        return $user->can('reservations.view');
    }

    public function create(User $user): bool
    {
        return $user->can('reservations.create');
    }

    public function update(User $user, Reservation $reservation): bool
    {
        return $user->can('reservations.update');
    }

    public function cancel(User $user, Reservation $reservation): bool
    {
        return $user->can('reservations.cancel');
    }

    public function approve(User $user, Reservation $reservation): bool
    {
        return $user->can('reservations.approve');
    }

    public function reject(User $user, Reservation $reservation): bool
    {
        return $user->can('reservations.reject');
    }
}

   