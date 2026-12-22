<?php

namespace App\Livewire\Clubs;

use App\Livewire\Clubs\Forms\UpdateClubContactForm;
use App\Models\Club;
use App\Services\ClubService;
use Flux\Flux;
use Illuminate\Contracts\View\View;
use Livewire\Component;

class EditClubContact extends Component {

    public Club $club;

    public UpdateClubContactForm $contactForm;

    public function mount(Club $club): void {
        $this->authorize('update', $club);

        $this->club = $club;

        $this->contactForm->fill([
            'website' => $club->website ?? '',
        ]);
    }

    public function saveContact(ClubService $clubService): void {
        $this->authorize('update', $this->club);

        $validated = $this->contactForm->validate();

        $this->club = $clubService->update($this->club, [
            'website' => $validated['website'] ?: null,
        ]);

        $this->resetValidation();

        Flux::toast(
            heading: 'Site web mis à jour',
            text: "Le site web du club {$this->club->name} a été mis à jour.",
            variant: 'success'
        );

        $this->dispatch('club-updated');
    }

    public function render(): View {
        return view('livewire.clubs.components.club-contact-form');
    }
}
