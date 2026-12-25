<?php

namespace App\Livewire\Clubs;

use App\Models\Club;
use App\Services\MandateService;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('components.layouts.app', ['title' => 'Historique des mandats'])]
class ClubMandateHistory extends Component {

    use WithPagination;

    public Club $club;
    public string $search = '';
    public string $year = '';

    public function mount(Club $club): void {
        $this->authorize('viewMandateHistory', $club);

        $this->club = $club;
    }

    public function updatedSearch(): void {
        $this->resetPage();
    }

    public function updatedYear(): void {
        $this->resetPage();
    }

    public function render(MandateService $mandateService): View {
        return view('livewire.clubs.club-mandate-history', [
            'mandates' => $mandateService->history($this->club, [
                'search' => $this->search,
                'year' => $this->year,
            ]),
            'years' => $mandateService->historyYears($this->club),
        ]);
    }
}
