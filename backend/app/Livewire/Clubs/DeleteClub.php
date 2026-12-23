<?php

namespace App\Livewire\Clubs;

use App\Models\Club;
use App\Services\ClubService;
use Flux\Flux;
use Illuminate\Contracts\View\View;
use Livewire\Component;

class DeleteClub extends Component {

    public Club $club;

    public function mount(Club $club): void {
        $this->club = $club;
    }

    public function delete(ClubService $clubService): void {
        $this->authorize('delete', $this->club);

        $name = $this->club->name;

        $clubService->delete($this->club);

        $this->modal('delete-club-'.$this->club->id)->close();

        Flux::toast(
            heading: 'Club supprimé',
            text: 'Le club '.$name.' a été supprimé.',
            variant: 'success'
        );

        $this->dispatch('club-updated');
    }

    public function render(): View {
        return view('livewire.clubs.delete-club');
    }
}
