<?php

namespace App\Listeners;

use App\Events\ReservationApproved;
use App\Services\NotificationService;

class SendReservationApprovedNotification {

    public function __construct(
        private readonly NotificationService $notificationService
    ) {}

    public function handle(ReservationApproved $event): void {
        $reservation = $event->reservation->loadMissing(['salle', 'activity', 'requester']);
        $requester = $reservation->requester;

        if (! $requester) {
            return;
        }

        $this->notificationService->sendWorkflow(
            $requester,
            "Votre réservation de {$reservation->salle->name} pour {$reservation->activity->title} a été approuvée.",
            route('activities.show', $reservation->activity)
        );
    }
}
