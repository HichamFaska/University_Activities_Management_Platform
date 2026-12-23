<?php

namespace App\Livewire\Filieres;

use App\Models\Filiere;
use App\Services\FiliereService;
use Flux\Flux;
use Illuminate\Contracts\View\View;
use Livewire\Component;

class DeleteFiliere extends Component {

    public Filiere $filiere;

    public function mount(Filiere $filiere): void {
        $this->filiere = $filiere;
    }

    public function delete(FiliereService $filiereService): void {
        $this->authorize('delete', $this->filiere);

        $name = $this->filiere->name;

        $filiereService->delete($this->filiere);

        $this->modal('delete-filiere-'.$this->filiere->id)->close();

        Flux::toast(
            heading: 'Filière supprimée',
            text: 'La filière '.$name.' a été supprimée.',
            variant: 'success'
        );

        $this->dispatch('filiere-deleted');
    }

    public function render(): View {
        return view('livewire.filieres.delete-filiere');
    }
}
