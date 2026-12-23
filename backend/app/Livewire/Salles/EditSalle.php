<?php

namespace App\Livewire\Salles;

use App\Enums\SalleType;
use App\Livewire\Forms\EditSalleForm;
use App\Models\Salle;
use App\Services\SalleService;
use Flux\Flux;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('components.layouts.app', ['title' => 'Modifier une salle'])]
class EditSalle extends Component {

    public Salle $salle;

    public EditSalleForm $form;

    public function mount(Salle $salle): void {
        $this->authorize('update', $salle);

        $this->salle = $salle;
        $this->form->setSalle($salle);
    }

    public function save(SalleService $salleService): void {
        $this->authorize('update', $this->salle);

        $validated = $this->form->validate();

        $this->salle = $salleService->update($this->salle, $validated);

        Flux::toast(
            heading: 'Salle modifiée',
            text: "La salle {$this->salle->name} a été mise à jour.",
            variant: 'success'
        );

        $this->dispatch('salle-updated', salleId: $this->salle->id);
    }

    public function render(): View {
        return view('livewire.salles.edit-salle', [
            'types' => SalleType::cases(),
        ]);
    }
}
