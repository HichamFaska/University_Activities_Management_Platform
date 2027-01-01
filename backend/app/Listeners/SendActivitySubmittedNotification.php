<?php

namespace App\Listeners;

use App\Enums\RolePermission;
use App\Events\ActivitySubmitted;
use App\Models\User;
use App\Services\Authorization\PermissionService;
use App\Services\NotificationService;

class SendActivitySubmittedNotification {

    public function __construct(
        private readonly NotificationService $notificationService,
        private readonly PermissionService $permissionService
    ) {}

    public function handle(ActivitySubmitted $event): void {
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
                "L'activité {$event->activity->title} est en attente de validation.",
                route('activities.show', $event->activity)
            );
        }
    }
}
