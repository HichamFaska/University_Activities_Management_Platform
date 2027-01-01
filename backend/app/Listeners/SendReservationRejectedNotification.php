<?php

namespace App\Listeners;

use App\Events\ReservationRejected;
use App\Services\NotificationService;

class SendReservationRejectedNotification {

    public function __construct(
        private readonly NotificationService $notificationService
    ) {}

    public function handle(ReservationRejected $event): void {
        $reservation = $event->reservation->loadMissing(['salle', 'activity', 'requester']);
        $requester = $reservation->requester;

        if (! $requester) {
            return;
        }

        $this->notificationService->sendWorkflow(
            $requester,
            "Votre réservation de {$reservation->salle->name} pour {$reservation->activity->title} a été rejetée.",
            route('activities.show', $reservation->activity)
        );
    }
}
