<?php

namespace App\Livewire\Clubs;

use App\Livewire\Clubs\Forms\UpdateMandateForm;
use App\Models\Mandate;
use App\Models\Position;
use App\Services\MandateService;
use Flux\Flux;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Livewire\Component;

class EditMandate extends Component {

    public Mandate $mandate;
    public UpdateMandateForm $form;

    public function mount(Mandate $mandate): void {
        $this->authorize('updateMandate', $mandate->club);

        $this->mandate = $mandate->loadMissing(['club', 'user', 'position']);
        $this->form->positionId = $this->mandate->position_id;
        $this->form->start_at = $this->mandate->start_at->toDateString();
        $this->form->end_at = $this->mandate->end_at->toDateString();
    }

    public function save(MandateService $mandateService): void {
        $this->authorize('updateMandate', $this->mandate->club);

        $validated = $this->form->validate();

        $mandate = $mandateService->update($this->mandate, [
            'position_id' => $validated['positionId'],
            'start_at' => $validated['start_at'],
            'end_at' => $validated['end_at'],
        ]);

        $this->mandate = $mandate->load(['club', 'user', 'position']);

        $this->modal('edit-mandate-'.$this->mandate->id)->close();
        $this->resetValidation();

        Flux::toast(
            heading: 'Mandat modifié',
            text: 'Le mandat de '.$this->mandate->user->full_name.' a été mis à jour.',
            variant: 'success'
        );

        $this->dispatch('mandate-updated');
    }

    public function render(): View {
        $positions = Position::query()
            ->whereDoesntHave('mandates', function (Builder $query) {
                $query->forClub($this->mandate->club)
                    ->active(today())
                    ->where('id', '!=', $this->mandate->id);
            })
            ->orderBy('name')
            ->get();

        return view('livewire.clubs.edit-mandate', [
            'positions' => $positions,
        ]);
    }
}
