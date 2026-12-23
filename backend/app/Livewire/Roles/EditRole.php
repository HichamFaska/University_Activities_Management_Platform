<?php

namespace App\Livewire\Roles;

use App\Livewire\Forms\EditRoleForm;
use App\Models\Role;
use App\Services\RoleService;
use Flux\Flux;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('components.layouts.app', ['title' => 'Modifier un rôle'])]
class EditRole extends Component {

    public Role $role;

    public EditRoleForm $form;

    public function mount(Role $role): void {
        $this->authorize('update', $role);

        $this->role = $role;
        $this->form->setRole($role);
    }

    public function save(RoleService $roleService): void {
        $this->authorize('update', $this->role);

        $validated = $this->form->validate();

        $roleService->update($this->role, $validated);

        Flux::toast(
            heading: 'Rôle modifié',
            text: 'Le rôle '.$this->role->name.' a été mis à jour.',
            variant: 'success'
        );

        $this->dispatch('role-updated', roleId: $this->role->id);
    }

    public function render() {
        return view('livewire.roles.edit-role');
    }
}
