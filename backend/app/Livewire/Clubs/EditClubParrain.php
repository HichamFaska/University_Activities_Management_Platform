<?php

namespace App\Livewire\Clubs;

use App\Livewire\Clubs\Forms\UpdateClubParrainForm;
use App\Models\Club;
use App\Models\User;
use App\Services\ClubService;
use Flux\Flux;
use Illuminate\Contracts\View\View;
use Livewire\Component;

class EditClubParrain extends Component {

    public Club $club;
    public UpdateClubParrainForm $parrainForm;
    public ?User $selectedParrain = null;

    public function mount(Club $club): void {
        $this->authorize('update', $club);

        $this->club = $club;
        $this->selectedParrain = $club->parrain;
        $this->parrainForm->clubId = $club->id;
        $this->parrainForm->parrainId = $club->parrain_id;
    }

    public function selectParrain(int $userId): void {
        $this->authorize('update', $this->club);

        $parrain = User::query()
            ->availableParrain($this->club->id)
            ->find($userId);

        if (! $parrain) {
            $this->addError(
                'parrainForm.parrainId',
                'Cette personne ne peut pas être associée à ce club.'
            );

            return;
        }

        $this->selectedParrain = $parrain;
        $this->parrainForm->parrainId = $parrain->id;
        $this->parrainForm->parrainSearch = '';
        $this->resetValidation('parrainForm.parrainId');
    }

    public function clearParrain(): void {
        $this->selectedParrain = null;
        $this->parrainForm->parrainId = null;
        $this->parrainForm->parrainSearch = '';
        $this->resetValidation('parrainForm.parrainId');
    }

    public function saveParrain(ClubService $clubService): void {
        $this->authorize('update', $this->club);

        $validated = $this->parrainForm->validate();

        $this->club = $clubService->update($this->club, [
            'parrain_id' => $validated['parrainId'],
        ]);

        $this->selectedParrain = $this->club->load('parrain')->parrain;
        $this->resetValidation();

        Flux::toast(
            heading: 'Parrain mis à jour',
            text: "La marraine ou le parrain du club {$this->club->name} a été mis à jour.",
            variant: 'success'
        );

        $this->dispatch('club-updated');
    }

    public function render(): View {
        return view('livewire.clubs.components.club-parrain-form', [
            'candidates' => User::query()
                ->availableParrain($this->club->id)
                ->search($this->parrainForm->parrainSearch)
                ->orderBy('first_name')
                ->limit(20)
                ->get(),
        ]);
    }
}
