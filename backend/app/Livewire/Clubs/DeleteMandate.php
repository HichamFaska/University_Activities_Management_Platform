<?php

namespace App\Livewire\Clubs;

use App\Models\Mandate;
use App\Services\MandateService;
use Flux\Flux;
use Illuminate\Contracts\View\View;
use Livewire\Component;

class DeleteMandate extends Component {

    public Mandate $mandate;

    public function mount(Mandate $mandate): void {
        $this->mandate = $mandate->loadMissing(['user', 'club', 'position']);
    }

    public function delete(MandateService $mandateService): void {
        $this->authorize('deleteMandate', $this->mandate->club);

        $mandateService->delete($this->mandate);

        $this->modal('delete-mandate-'.$this->mandate->id)->close();

        Flux::toast(
            heading: 'Mandat supprimé',
            text: 'Le mandat de '.$this->mandate->user->full_name.' au poste de '.$this->mandate->position->name.' a été supprimé.',
            variant: 'success'
        );

        $this->dispatch('mandate-deleted');
    }

    public function render(): View {
        return view('livewire.clubs.delete-mandate');
    }
}
