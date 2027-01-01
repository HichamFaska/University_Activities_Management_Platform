<?php

namespace App\Listeners;

use App\Enums\RolePermission;
use App\Events\ReservationRequested;
use App\Models\User;
use App\Services\Authorization\PermissionService;
use App\Services\NotificationService;

class SendReservationRequestedNotification {

    public function __construct(
        private readonly NotificationService $notificationService,
        private readonly PermissionService $permissionService
    ) {}

    public function handle(ReservationRequested $event): void {
        $reservation = $event->reservation->loadMissing(['salle', 'activity']);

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
                "Une demande de réservation pour {$reservation->salle->name} ({$reservation->activity->title}) est en attente de validation.",
                route('reservations.validations')
            );
        }
    }
}
