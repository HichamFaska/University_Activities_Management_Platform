<?php

namespace App\Livewire\Users;

use App\Livewire\Forms\EditUserForm;
use App\Models\User;
use App\Services\UserService;
use Flux\Flux;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('components.layouts.app', ['title' => 'Modifier un utilisateur'])]
class EditUser extends Component {

    public User $user;

    public EditUserForm $form;

    public function mount(User $user): void {
        $this->user = $user;
        $this->form->setUser($user);
    }

    public function save(UserService $userService): void {
        $this->authorize('update', $this->user);

        $validated = $this->form->validate();

        $this->user = $userService->update($this->user, $validated);

        Flux::toast(
            heading: 'Utilisateur mis à jour',
            text: 'Les informations de '.$this->user->full_name.' ont été mises à jour.',
            variant: 'success'
        );

        $this->dispatch('user-updated');
    }

    public function render() {
        return view('livewire.users.edit-user');
    }
}
