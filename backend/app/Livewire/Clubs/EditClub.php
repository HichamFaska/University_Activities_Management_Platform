<?php

namespace App\Livewire\Clubs;

use App\Models\Club;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Layout;
use Livewire\Attributes\On;
use Livewire\Component;

#[Layout('components.layouts.app', ['title' => 'Modifier le club'])]
class EditClub extends Component {

    public Club $club;

    public function mount(Club $club): void {
        $this->authorize('update', $club);

        $this->club = $club;
    }

    #[On('club-updated')]
    public function refreshClub(): void {
        $this->club->refresh();
    }

    public function render(): View {
        return view('livewire.clubs.edit-club');
    }
}
