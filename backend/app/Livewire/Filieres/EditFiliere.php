<?php

namespace App\Livewire\Filieres;

use App\Livewire\Forms\EditFiliereForm;
use App\Models\Filiere;
use App\Services\FiliereService;
use Flux\Flux;
use Livewire\Attributes\On;
use Livewire\Component;

class EditFiliere extends Component {

    public EditFiliereForm $form;

    #[On('edit-filiere')]
    public function edit(int $filiereId): void {

        $filiere = Filiere::findOrFail($filiereId);

        $this->authorize('update', $filiere);

        $this->resetValidation();

        $this->form->setFiliere($filiere);

        Flux::modal('edit-filiere')->show();
    }

    public function save(FiliereService $filiereService): void {
        $this->authorize('update', $this->form->filiere);

        $validated = $this->form->validate();

        $filiere = $this->form->filiere;

        $filiereService->update($filiere, $validated);

        Flux::modal('edit-filiere')->close();

        Flux::toast(
            heading: 'Filière modifiée',
            text: 'La filière a été modifiée avec succès.',
            variant: 'success'
        );

        $this->dispatch(
            'filiere-updated',
            filiereId: $filiere->id
        );

        $this->form->reset();
        $this->resetValidation();
    }

    public function render() {
        return view('livewire.filieres.edit-filiere');
    }
}
