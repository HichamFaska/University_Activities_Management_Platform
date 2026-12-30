<?php

namespace App\Services;

use App\Models\Club;
use App\Models\User;
use App\Notifications\MembershipNotification;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Notification;

class NotificationService {

    public function send(User|Collection $users, Club $club, string $message): void {
        Notification::send($users, new MembershipNotification($message, $club));
    }
}
