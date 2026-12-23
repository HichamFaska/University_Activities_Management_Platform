<?php

namespace App\Livewire\Clubs;

use App\Livewire\Clubs\Forms\UpdateClubInformationForm;
use App\Models\Club;
use App\Services\ClubService;
use Flux\Flux;
use Illuminate\Contracts\View\View;
use Livewire\Component;

class EditClubInformation extends Component {

    public Club $club;

    public UpdateClubInformationForm $informationForm;

    public function mount(Club $club): void {
        $this->authorize('update', $club);

        $this->club = $club;

        $this->informationForm->fill([
            'name' => $club->name,
            'acronym' => $club->acronym ?? '',
            'description' => $club->description ?? '',
            'founded_at' => $club->founded_at?->format('Y-m-d') ?? '',
        ]);
    }

    public function saveInformation(ClubService $clubService): void {
        $this->authorize('update', $this->club);

        $validated = $this->informationForm->validate();

        $this->club = $clubService->update($this->club, [
            'name' => $validated['name'],
            'acronym' => $validated['acronym'] ?: null,
            'description' => $validated['description'] ?: null,
            'founded_at' => $validated['founded_at'] ?: null,
        ]);

        $this->resetValidation();

        Flux::toast(
            heading: 'Informations mises à jour',
            text: "Les informations du club {$this->club->name} ont été mises à jour.",
            variant: 'success'
        );

        $this->dispatch('club-updated');

        $this->redirectRoute('clubs.edit', ['club' => $this->club], navigate: false);
    }

    public function render(): View {
        return view('livewire.clubs.components.club-information-form');
    }
}
