<?php

namespace App\Livewire\Users;

use App\Livewire\Forms\ChangeUserRoleForm;
use App\Models\Role;
use App\Models\User;
use App\Services\UserService;
use Flux\Flux;
use Livewire\Component;

class ChangeUserRole extends Component {

    public User $user;

    public ChangeUserRoleForm $form;

    public function mount(User $user): void {
        $this->user = $user;
        $this->form->setUser($user);
    }

    public function confirm(): void {
        $this->form->validateOnly('roleId');

        $this->form->reset('confirmation');

        $this->modal('confirm-user-role-'.$this->user->uuid)->show();
    }

    public function save(UserService $userService): void {
        $validated = $this->form->validate();

        $this->user = $userService->changeRole($this->user, $validated['roleId']);

        $this->form->reset('confirmation');

        $this->modal('confirm-user-role-'.$this->user->uuid)->close();
        $this->modal('change-user-role-'.$this->user->uuid)->close();

        Flux::toast(
            heading: 'Rôle modifié',
            text: 'Le rôle de '.$this->user->full_name.' a été mis à jour.',
            variant: 'success'
        );

        $this->dispatch('user-updated');
    }

    public function render() {
        return view('livewire.users.change-user-role', [
            'roles' => Role::orderBy('name')->get(),
        ]);
    }
}
