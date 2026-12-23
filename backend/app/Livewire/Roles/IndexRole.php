<?php

namespace App\Livewire\Roles;

use App\Models\Role;
use App\Services\RoleService;
use Livewire\Attributes\Layout;
use Livewire\Attributes\On;
use Livewire\Component;

#[Layout('components.layouts.app', ['title' => 'Rôles et permissions'])]
class IndexRole extends Component {

    public function mount(): void {
        $this->authorize('viewAny', Role::class);
    }

    #[On('role-deleted')]
    public function refreshRoles(): void {}

    public function render(RoleService $roleService) {
        return view('livewire.roles.index-role', [
            'roles' => $roleService->index(),
        ]);
    }
}
