<?php

namespace App\Livewire\Positions;

use App\Livewire\Forms\CreatePositionForm;
use App\Models\Position;
use App\Services\PositionService;
use Flux\Flux;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('components.layouts.app', ['title' => 'Créer un poste'])]
class CreatePosition extends Component {

    public CreatePositionForm $form;

    public function mount(): void {
        $this->authorize('create', Position::class);
    }

    public function save(PositionService $positionService): void {
        $this->authorize('create', Position::class);

        $validated = $this->form->validate();

        $position = $positionService->create($validated);

        $this->form->reset();
        $this->resetValidation();

        Flux::toast(
            heading: 'Poste créé',
            text: 'Le poste '.$position->name.' a été créé.',
            variant: 'success'
        );

        $this->dispatch('position-created', positionId: $position->id);
    }

    public function render() {
        return view('livewire.positions.create-position');
    }
}
