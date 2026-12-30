<?php

namespace App\Listeners;

use App\Events\MembershipRejected;
use App\Services\NotificationService;

class SendMembershipRejectedNotification {

    public function __construct(
        private readonly NotificationService $notificationService
    ) {}

    public function handle(MembershipRejected $event): void {
        $this->notificationService->send(
            $event->user,
            $event->club,
            "Votre demande d’adhésion au club {$event->club->name} a été refusée."
        );
    }
}
