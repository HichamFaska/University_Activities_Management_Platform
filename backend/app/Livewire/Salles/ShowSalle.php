<?php

namespace App\Livewire\Salles;

use App\Models\Salle;
use App\Services\SalleService;
use Flux\Flux;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Layout;
use Livewire\Attributes\On;
use Livewire\Component;

#[Layout('components.layouts.app', ['title' => 'Détails de la salle'])]
class ShowSalle extends Component {

    public Salle $salle;

    public function mount(Salle $salle): void {
        $this->authorize('view', $salle);

        $this->salle = $salle;
    }

    #[On('salle-updated')]
    public function refreshSalle(): void {
        $this->salle->refresh();
    }

    public function toggleAvailability(SalleService $salleService): void {
        $this->authorize('update', $this->salle);

        $this->salle = $salleService->toggleAvailability($this->salle);

        Flux::toast(
            heading: $this->salle->isAvailable() ? 'Salle disponible' : 'Salle indisponible',
            text: "La salle {$this->salle->name} est maintenant "
                .($this->salle->isAvailable() ? 'disponible.' : 'marquée indisponible.'),
            variant: 'success'
        );

        $this->dispatch('salle-updated', salleId: $this->salle->id);
    }

    public function render(): View {
        return view('livewire.salles.show-salle');
    }
}
