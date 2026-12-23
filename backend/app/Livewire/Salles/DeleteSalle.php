<?php

namespace App\Livewire\Salles;

use App\Models\Salle;
use App\Services\SalleService;
use Flux\Flux;
use Illuminate\Contracts\View\View;
use Livewire\Component;

class DeleteSalle extends Component {

    public Salle $salle;

    public ?string $redirectTo = null;

    public bool $inMenu = false;

    public bool $showLabel = false;

    public function mount(Salle $salle, ?string $redirectTo = null, bool $inMenu = false, bool $showLabel = false): void {
        $this->salle = $salle;
        $this->redirectTo = $redirectTo;
        $this->inMenu = $inMenu;
        $this->showLabel = $showLabel;
    }

    public function delete(SalleService $salleService): void {
        $this->authorize('delete', $this->salle);

        $name = $this->salle->name;

        $salleService->delete($this->salle);

        $this->modal('delete-salle-'.$this->salle->id)->close();

        Flux::toast(
            heading: 'Salle supprimée',
            text: "La salle {$name} a été supprimée.",
            variant: 'success'
        );

        $this->dispatch('salle-deleted');

        if ($this->redirectTo) {
            $this->redirectRoute($this->redirectTo, navigate: true);
        }
    }

    public function render(): View {
        return view('livewire.salles.delete-salle');
    }
}
