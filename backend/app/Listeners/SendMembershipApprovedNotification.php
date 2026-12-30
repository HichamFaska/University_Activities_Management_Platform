<?php

namespace App\Listeners;

use App\Events\MembershipApproved;
use App\Services\NotificationService;

class SendMembershipApprovedNotification {

    public function __construct(
        private readonly NotificationService $notificationService
    ) {}

    public function handle(MembershipApproved $event): void {
        $this->notificationService->send(
            $event->user,
            $event->club,
            "Votre demande d’adhésion au club {$event->club->name} a été acceptée."
        );
    }
}
