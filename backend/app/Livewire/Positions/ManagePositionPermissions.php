<?php

namespace App\Livewire\Positions;

use App\Livewire\Forms\AssignPositionPermissionsForm;
use App\Models\Permission;
use App\Models\Position;
use App\Services\Authorization\Position\PositionPermissionService;
use Flux\Flux;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('components.layouts.app', ['title' => 'Permissions du poste'])]
class ManagePositionPermissions extends Component {

    public Position $position;

    public AssignPositionPermissionsForm $form;

    public function mount(Position $position): void {
        $this->authorize('view', $position);

        $this->position = $position;
        $this->form->permissions = $position->permissions()
            ->pluck('permissions.id')
            ->map(fn ($id) => (string) $id)
            ->all();
    }

    public function save(PositionPermissionService $positionPermissionService): void {
        $this->authorize('assignPermissions', $this->position);

        $validated = $this->form->validate();

        $positionPermissionService->sync($this->position, $validated['permissions']);

        Flux::toast(
            heading: 'Permissions mises à jour',
            text: 'Les permissions du poste '.$this->position->name.' ont été mises à jour.',
            variant: 'success'
        );

        $this->dispatch('position-permissions-updated', positionId: $this->position->id);
    }

    public function render() {
        return view('livewire.positions.manage-position-permissions', [
            'permissions' => Permission::orderBy('name')->get(),
        ]);
    }
}
