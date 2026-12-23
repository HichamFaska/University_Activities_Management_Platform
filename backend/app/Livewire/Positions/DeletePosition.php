<?php

namespace App\Livewire\Positions;

use App\Models\Position;
use App\Services\PositionService;
use Flux\Flux;
use Livewire\Component;

class DeletePosition extends Component {

    public Position $position;

    public function mount(Position $position): void {
        $this->position = $position;
    }

    public function delete(PositionService $positionService): void {
        $this->authorize('delete', $this->position);

        if (! $positionService->delete($this->position)) {
            $this->modal('delete-position-'.$this->position->id)->close();

            Flux::toast(
                heading: 'Suppression impossible',
                text: 'Le poste '.$this->position->name.' est occupé dans un mandat.',
                variant: 'danger'
            );

            return;
        }

        $this->modal('delete-position-'.$this->position->id)->close();

        Flux::toast(
            heading: 'Poste supprimé',
            text: 'Le poste '.$this->position->name.' a été supprimé.',
            variant: 'success'
        );

        $this->dispatch('position-deleted');
    }

    public function render() {
        return view('livewire.positions.delete-position');
    }
}
