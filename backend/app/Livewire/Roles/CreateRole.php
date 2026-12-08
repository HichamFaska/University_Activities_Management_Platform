<?php

namespace App\Livewire\Roles;

use App\Livewire\Forms\CreateRoleForm;
use App\Services\RoleService;
use Flux\Flux;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('components.layouts.app', ['title' => 'Créer un rôle'])]
class CreateRole extends Component {

    public CreateRoleForm $form;

    public function save(RoleService $roleService): void {
        $validated = $this->form->validate();

        $role = $roleService->create($validated);

        $this->form->reset();
        $this->resetValidation();

        Flux::toast(
            heading: 'Rôle créé',
            text: 'Le rôle '.$role->name.' a été créé.',
            variant: 'success'
        );

        $this->dispatch('role-created', roleId: $role->id);
    }

    public function render() {
        return view('livewire.roles.create-role');
    }
}
