<?php

namespace App\Listeners;

use App\Enums\RolePermission;
use App\Events\ReservationCancelled;
use App\Models\User;
use App\Services\Authorization\PermissionService;
use App\Services\NotificationService;

class SendReservationCancelledNotification {

    public function __construct(
        private readonly NotificationService $notificationService,
        private readonly PermissionService $permissionService
    ) {}

    public function handle(ReservationCancelled $event): void {
        $reservation = $event->reservation->loadMissing(['salle', 'activity', 'requester']);
        $activity = $reservation->activity;

        $cancelledByRequester = $event->cancelledBy === null
            || $event->cancelledBy->id === $reservation->requested_by;

        if (! $cancelledByRequester) {
            if ($reservation->requester) {
                $this->notificationService->sendWorkflow(
                    $reservation->requester,
                    "Votre réservation de {$reservation->salle->name} pour {$activity->title} a été annulée.",
                    route('activities.show', $activity)
                );
            }

            return;
        }

        $recipients = User::query()
            ->where('is_active', true)
            ->get()
            ->filter(fn (User $user) => $this->permissionService->hasAnyPermission(
                $user,
                [
                    RolePermission::RESERVATIONS_APPROVE->value,
                    RolePermission::RESERVATIONS_REJECT->value,
                ]
            ));

        foreach ($recipients as $recipient) {
            $this->notificationService->sendWorkflow(
                $recipient,
                "La réservation de {$reservation->salle->name} pour {$activity->title} a été annulée par son demandeur.",
                route('activities.show', $activity)
            );
        }
    }
}
