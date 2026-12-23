<?php

namespace App\Livewire\Filieres;

use App\Livewire\Forms\CreateFiliereForm;
use App\Models\Filiere;
use App\Services\FiliereService;
use Flux\Flux;
use Livewire\Component;

class CreateFiliere extends Component {

    public CreateFiliereForm $form;

    public function save(FiliereService $filiereService): void {
        $this->authorize('create', Filiere::class);

        $validated = $this->form->validate();

        $filiere = $filiereService->create($validated);

        $this->form->reset();
        $this->resetValidation();

        Flux::modal('create-filiere')->close();

        Flux::toast(
            heading: 'Filière créée',
            text: 'La filière '.$filiere->name.' a été créée avec succès.',
            variant: 'success'
        );

        $this->dispatch(
            'filiere-created',
            filiereId: $filiere->id
        );
    }

    public function render() {
        return view('livewire.filieres.create-filiere');
    }
}
