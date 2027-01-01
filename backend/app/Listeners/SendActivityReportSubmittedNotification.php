<?php

namespace App\Listeners;

use App\Enums\RolePermission;
use App\Events\ActivityReportSubmitted;
use App\Models\User;
use App\Services\Authorization\PermissionService;
use App\Services\NotificationService;

class SendActivityReportSubmittedNotification {

    public function __construct(
        private readonly NotificationService $notificationService,
        private readonly PermissionService $permissionService
    ) {}

    public function handle(ActivityReportSubmitted $event): void {
        $report = $event->report->loadMissing('activity');

        $recipients = User::query()
            ->where('is_active', true)
            ->get()
            ->filter(fn (User $user) => $this->permissionService->hasAnyPermission(
                $user,
                [
                    RolePermission::ACTIVITIES_VALIDATE->value,
                    RolePermission::ACTIVITIES_REJECT->value,
                ]
            ));

        foreach ($recipients as $recipient) {
            $this->notificationService->sendWorkflow(
                $recipient,
                "Le bilan de l'activité {$report->activity->title} est en attente de validation.",
                route('activities.show', $report->activity)
            );
        }
    }
}
