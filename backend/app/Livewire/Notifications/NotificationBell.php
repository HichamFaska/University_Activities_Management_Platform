<?php

namespace App\Livewire\Notifications;

use App\Models\Club;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\On;
use Livewire\Component;

class NotificationBell extends Component {

    public int $unreadCount = 0;

    public function mount(): void {
        $this->unreadCount = auth()->user()
            ->unreadNotifications()
            ->count();
    }

    #[On('notification-received')]
    public function received(array $notification): void {
        $this->unreadCount++;
        $this->dispatch('notification-toast', message: $notification['message']);
    }

    public function markAllAsRead(): void {
        auth()->user()
            ->unreadNotifications()
            ->update(['read_at' => now()]);

        $this->unreadCount = 0;
    }

    public function openNotification(string $notificationId): void {
        $notification = auth()->user()
            ->notifications()
            ->whereKey($notificationId)
            ->first();

        if (! $notification) {
            return;
        }

        $notification->markAsRead();

        if (! empty($notification->data['url'])) {
            $this->redirect($notification->data['url'], navigate: true);

            return;
        }

        $club = Club::find($notification->data['club_id'] ?? null);

        if (! $club) {
            $this->redirectRoute('dashboard', navigate: true);

            return;
        }

        if (auth()->user()->can('viewMembershipRequests', $club)) {
            $this->redirectRoute('clubs.requests', $club, navigate: true);

            return;
        }

        $this->redirectRoute('clubs.show', $club, navigate: true);
    }

    public function render(): View {
        return view('livewire.notifications.notification-bell', [
            'notifications' => auth()->user()
                ->notifications()
                ->latest()
                ->limit(10)
                ->get(),
        ]);
    }
}
