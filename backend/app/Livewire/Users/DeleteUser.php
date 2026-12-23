<?php

namespace App\Livewire\Users;

use App\Models\User;
use App\Services\UserService;
use Flux\Flux;
use Livewire\Component;

class DeleteUser extends Component {

    public User $user;

    public function mount(User $user): void {
        $this->user = $user;
    }

    public function delete(UserService $userService): void {
        if ($this->user->is(auth()->user())) {
            Flux::toast(
                heading: 'Suppression impossible',
                text: 'Vous ne pouvez pas supprimer votre propre compte.',
                variant: 'warning'
            );

            return;
        }

        $this->authorize('delete', $this->user);

        $userService->delete($this->user);

        $this->modal('delete-user-'.$this->user->uuid)->close();

        Flux::toast(
            heading: 'Utilisateur supprimé',
            text: 'Le compte de '.$this->user->full_name.' a été supprimé.',
            variant: 'success'
        );

        $this->dispatch('user-updated');
    }

    public function render() {
        return view('livewire.users.delete-user');
    }
}
