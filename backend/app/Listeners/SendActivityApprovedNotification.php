<?php

namespace App\Listeners;

use App\Events\ActivityApproved;
use App\Services\NotificationService;

class SendActivityApprovedNotification {

    public function __construct(
        private readonly NotificationService $notificationService
    ) {}

    public function handle(ActivityApproved $event): void {
        $owner = $event->activity->user;

        if (! $owner) {
            return;
        }

        $this->notificationService->sendWorkflow(
            $owner,
            "Votre activité {$event->activity->title} a été approuvée.",
            route('activities.show', $event->activity)
        );
    }
}
