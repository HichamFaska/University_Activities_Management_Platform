<?php

namespace App\Livewire\Roles;

use App\Models\Role;
use App\Services\RoleService;
use Flux\Flux;
use Livewire\Component;

class DeleteRole extends Component {

    public Role $role;

    public function mount(Role $role): void {
        $this->role = $role;
    }

    public function delete(RoleService $roleService): void {
        $this->authorize('delete', $this->role);

        if (! $roleService->delete($this->role)) {
            Flux::toast(
                heading: 'Suppression impossible',
                text: 'Le rôle '.$this->role->name.' est attribué à des utilisateurs.',
                variant: 'warning'
            );

            return;
        }

        $this->modal('delete-role-'.$this->role->id)->close();

        Flux::toast(
            heading: 'Rôle supprimé',
            text: 'Le rôle '.$this->role->name.' a été supprimé.',
            variant: 'success'
        );

        $this->dispatch('role-deleted');
    }

    public function render() {
        return view('livewire.roles.delete-role');
    }
}
