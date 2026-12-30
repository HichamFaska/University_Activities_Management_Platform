<?php

namespace App\Listeners;

use App\Enums\RolePermission;
use App\Events\MembershipRequested;
use App\Models\User;
use App\Services\NotificationService;
use App\Services\Authorization\PermissionService;

class SendMembershipRequestedNotification {

    public function __construct(
        private readonly NotificationService $notificationService,
        private readonly PermissionService $permissionService
    ) {}

    public function handle(MembershipRequested $event): void {
        $recipients = User::query()
            ->where('is_active', true)
            ->get()
            ->filter(fn (User $user) => $this->permissionService->hasPermission(
                $user,
                RolePermission::MEMBERSHIPS_VIEW->value,
                $event->club
            ));

        foreach ($recipients as $recipient) {
            $this->notificationService->send(
                $recipient,
                $event->club,
                "{$event->user->full_name} a demandé à rejoindre le club {$event->club->name}."
            );
        }
    }
}
