<?php

namespace App\Listeners;

use App\Events\ActivityRejected;
use App\Services\NotificationService;

class SendActivityRejectedNotification {

    public function __construct(
        private readonly NotificationService $notificationService
    ) {}

    public function handle(ActivityRejected $event): void {
        $owner = $event->activity->user;

        if (! $owner) {
            return;
        }

        $this->notificationService->sendWorkflow(
            $owner,
            "Votre activité {$event->activity->title} a été rejetée.",
            route('activities.show', $event->activity)
        );
    }
}
