<?php

namespace App\Livewire\Clubs;

use App\Livewire\Clubs\Forms\UpdateClubSocialForm;
use App\Models\Club;
use App\Services\ClubService;
use Flux\Flux;
use Illuminate\Contracts\View\View;
use Livewire\Component;

class EditClubSocial extends Component {

    public Club $club;

    public UpdateClubSocialForm $socialForm;

    public function mount(Club $club): void {
        $this->authorize('update', $club);

        $this->club = $club;

        $this->socialForm->fill([
            'facebook' => $club->social_links['facebook'] ?? '',
            'instagram' => $club->social_links['instagram'] ?? '',
            'whatsapp' => $club->social_links['whatsapp'] ?? '',
            'linkedin' => $club->social_links['linkedin'] ?? '',
        ]);
    }

    public function saveSocial(ClubService $clubService): void {
        $this->authorize('update', $this->club);

        $validated = $this->socialForm->validate();

        $socialLinks = array_filter([
            'facebook' => $validated['facebook'],
            'instagram' => $validated['instagram'],
            'whatsapp' => $validated['whatsapp'],
            'linkedin' => $validated['linkedin'],
        ]);

        $this->club = $clubService->update($this->club, [
            'social_links' => $socialLinks ?: null,
        ]);

        $this->resetValidation();

        Flux::toast(
            heading: 'Réseaux sociaux mis à jour',
            text: "Les réseaux sociaux du club {$this->club->name} ont été mis à jour.",
            variant: 'success'
        );

        $this->dispatch('club-updated');
    }

    public function render(): View {
        return view('livewire.clubs.components.club-social-form');
    }
}
