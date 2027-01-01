<?php

namespace App\Listeners;

use App\Events\ActivityReportApproved;
use App\Services\NotificationService;

class SendActivityReportApprovedNotification {

    public function __construct(
        private readonly NotificationService $notificationService
    ) {}

    public function handle(ActivityReportApproved $event): void {
        $report = $event->report->loadMissing(['activity', 'author']);

        if (! $report->author) {
            return;
        }

        $this->notificationService->sendWorkflow(
            $report->author,
            "Votre bilan de l'activité {$report->activity->title} a été approuvé.",
            route('activities.show', $report->activity)
        );
    }
}
