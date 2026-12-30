<?php

namespace App\Notifications;

use App\Models\Club;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\BroadcastMessage;
use Illuminate\Notifications\Notification;

class MembershipNotification extends Notification implements ShouldBroadcast, ShouldQueue {

    use Queueable;

    public function __construct(
        private readonly string $message,
        private readonly Club $club
    ) {}

    public function via(object $notifiable): array {
        return ['database', 'broadcast'];
    }

    public function toDatabase(object $notifiable): array {
        return [
            'message' => $this->message,
            'club_id' => $this->club->id,
            'club_name' => $this->club->name,
        ];
    }

    public function toBroadcast(object $notifiable): BroadcastMessage {
        return new BroadcastMessage($this->toDatabase($notifiable));
    }

    public function toArray(object $notifiable): array {
        return $this->toDatabase($notifiable);
    }
}
