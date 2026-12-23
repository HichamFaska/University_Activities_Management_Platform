<?php

namespace App\Livewire\Roles;

use App\Livewire\Forms\AssignRolePermissionsForm;
use App\Models\Permission;
use App\Models\Role;
use App\Services\Authorization\Role\RolePermissionService;
use Flux\Flux;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('components.layouts.app', ['title' => 'Permissions du rôle'])]
class ManageRolePermissions extends Component {

    public Role $role;

    public AssignRolePermissionsForm $form;

    public function mount(Role $role): void {
        $this->authorize('view', $role);

        $this->role = $role;
        $this->form->permissions = $role->permissions()
            ->pluck('permissions.id')
            ->map(fn ($id) => (string) $id)
            ->all();
    }

    public function save(RolePermissionService $rolePermissionService): void {
        $this->authorize('assignPermissions', $this->role);

        $validated = $this->form->validate();

        $rolePermissionService->sync($this->role, $validated['permissions']);

        Flux::toast(
            heading: 'Permissions mises à jour',
            text: 'Les permissions du rôle '.$this->role->name.' ont été mises à jour.',
            variant: 'success'
        );

        $this->dispatch('role-permissions-updated', roleId: $this->role->id);
    }

    public function render() {
        return view('livewire.roles.manage-role-permissions', [
            'permissions' => Permission::orderBy('name')->get(),
        ]);
    }
}
