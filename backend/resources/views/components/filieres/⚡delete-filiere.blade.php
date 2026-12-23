<?php

use Illuminate\Support\Facades\Gate;
use App\Models\Filiere;
use App\Services\FiliereService;
use Flux\Flux;
use Illuminate\Support\Facades\DB;
use Livewire\Component;

new class extends Component {

    public Filiere $filiere;

    public function mount(Filiere $filiere): void {
        $this->filiere = $filiere;
    }

    public function clearErrors(): void {
    $this->resetValidation();
    }

    public function delete(FiliereService $filiereService): void {

        Gate::authorize('delete', $this->filiere);

        $this->resetValidation();

        $name = $this->filiere->name;

        $deleted = DB::transaction(function () use ($filiereService) {

            $filiere = Filiere::query()
                ->lockForUpdate()
                ->findOrFail($this->filiere->id);

            if ($filiere->students()->exists()) {

                $this->addError(
                    'delete',
                    'Impossible de supprimer une filière contenant des étudiants.'
                );

                return false;
            }

            return $filiereService->delete($filiere);
        });

        if (!$deleted) {
            return;
        }

        $this->modal(
            'delete-filiere-'.$this->filiere->id
        )->close();

        Flux::toast(
            heading: 'Filière supprimée',
            text: 'La filière '.$name.' a été supprimée avec succès.',
            variant: 'success'
        );

        $this->dispatch('filiere-deleted');
    }
};
?>

<div>
    @can('delete', $filiere)

        <flux:modal.trigger name="delete-filiere-{{ $filiere->id }}">

            <flux:button
                variant="danger"
                size="sm"
                icon="trash"
                wire:click="clearErrors"
            >
                Supprimer
            </flux:button>

        </flux:modal.trigger>

        <flux:modal
            name="delete-filiere-{{ $filiere->id }}"
            class="md:w-[450px]"
        >

            <form wire:submit="delete" class="space-y-6">

                <div>
                    <flux:heading size="lg">
                        Supprimer une filière
                    </flux:heading>

                    <flux:text class="mt-2">
                        Êtes-vous sûre de vouloir supprimer la filière
                        <strong>{{ $filiere->name }}</strong>
                        ({{ $filiere->code }}) ?
                    </flux:text>

                    <flux:text class="mt-2 text-red-600">
                        Cette action est irréversible.
                    </flux:text>
                </div>

                <flux:error name="delete" />

                <div class="flex justify-end gap-3">

                    <flux:modal.close>
                        <flux:button
                            type="button"
                            variant="ghost"
                        >
                            Annuler
                        </flux:button>
                    </flux:modal.close>

                    <flux:button
                        type="submit"
                        variant="danger"
                        icon="trash"
                        wire:loading.attr="disabled"
                    >
                        Supprimer
                    </flux:button>

                </div>

            </form>

        </flux:modal>

   @endcan
</div>