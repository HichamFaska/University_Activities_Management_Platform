<?php

namespace App\Livewire\Positions;

use App\Livewire\Forms\EditPositionForm;
use App\Models\Position;
use App\Services\PositionService;
use Flux\Flux;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('components.layouts.app', ['title' => 'Modifier un poste'])]
class EditPosition extends Component {

    public Position $position;

    public EditPositionForm $form;

    public function mount(Position $position): void {
        $this->authorize('update', $position);

        $this->position = $position;
        $this->form->setPosition($position);
    }

    public function save(PositionService $positionService): void {
        $this->authorize('update', $this->position);

        $validated = $this->form->validate();

        $this->position = $positionService->update($this->position, $validated);

        Flux::toast(
            heading: 'Poste modifié',
            text: 'Le poste '.$this->position->name.' a été mis à jour.',
            variant: 'success'
        );

        $this->dispatch('position-updated', positionId: $this->position->id);
    }

    public function render() {
        return view('livewire.positions.edit-position');
    }
}
