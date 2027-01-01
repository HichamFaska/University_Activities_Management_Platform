<?php

namespace App\Services;

use App\Models\Club;
use App\Models\User;
use App\Notifications\MembershipNotification;
use App\Notifications\WorkflowNotification;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Notification;

class NotificationService {

    public function send(User|Collection $users, Club $club, string $message): void {
        Notification::send($users, new MembershipNotification($message, $club));
    }

    public function sendWorkflow(User|Collection $users, string $message, string $url): void {
        Notification::send($users, new WorkflowNotification($message, $url));
    }
}
