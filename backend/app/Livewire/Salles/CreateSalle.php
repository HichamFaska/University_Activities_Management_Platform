<?php

namespace App\Livewire\Salles;

use App\Enums\SalleType;
use App\Livewire\Forms\CreateSalleForm;
use App\Models\Salle;
use App\Services\SalleService;
use Flux\Flux;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('components.layouts.app', ['title' => 'Créer une salle'])]
class CreateSalle extends Component {

    public CreateSalleForm $form;

    public function mount(): void {
        $this->form->type = SalleType::default()->value;
    }

    public function save(SalleService $salleService): void {
        $this->authorize('create', Salle::class);

        $validated = $this->form->validate();

        $salle = $salleService->create($validated);

        $this->form->reset();
        $this->resetValidation();

        Flux::toast(
            heading: 'Salle créée',
            text: "La salle {$salle->name} a été créée.",
            variant: 'success'
        );

        $this->dispatch('salle-created', salleId: $salle->id);

        $this->redirect(route('salles.index'), navigate: true);
    }

    public function render(): View {
        return view('livewire.salles.create-salle', [
            'types' => SalleType::cases(),
        ]);
    }
}
