<?php

namespace App\Livewire\Users;

use App\Models\User;
use App\Services\UserService;
use Flux\Flux;
use Livewire\Component;

class ToggleUserStatus extends Component {

    public User $user;

    public function mount(User $user): void {
        $this->user = $user;
    }

    public function toggle(UserService $userService): void {
        if ($this->user->is(auth()->user())) {
            Flux::toast(
                heading: 'Action impossible',
                text: 'Vous ne pouvez pas modifier le statut de votre propre compte.',
                variant: 'warning'
            );

            return;
        }

        $this->authorize($this->user->isActive() ? 'block' : 'unblock', $this->user);

        $this->user = $userService->toggleStatus($this->user);

        $this->modal('toggle-user-status-'.$this->user->uuid)->close();

        Flux::toast(
            heading: $this->user->isActive() ? 'Compte activé' : 'Compte désactivé',
            text: 'Le compte de '.$this->user->full_name.' a été '.
                ($this->user->isActive() ? 'activé.' : 'désactivé.'),
            variant: 'success'
        );

        $this->dispatch('user-updated');
    }

    public function render() {
        return view('livewire.users.toggle-user-status');
    }
}
