<?php

namespace App\Listeners;

use App\Events\ActivityReportRejected;
use App\Services\NotificationService;

class SendActivityReportRejectedNotification {

    public function __construct(
        private readonly NotificationService $notificationService
    ) {}

    public function handle(ActivityReportRejected $event): void {
        $report = $event->report->loadMissing(['activity', 'author']);

        if (! $report->author) {
            return;
        }

        $this->notificationService->sendWorkflow(
            $report->author,
            "Votre bilan de l'activité {$report->activity->title} a été rejeté.",
            route('activities.show', $report->activity)
        );
    }
}
