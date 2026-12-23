<?php

namespace App\Livewire\Clubs;

use App\Models\Club;
use App\Services\ClubService;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Layout;
use Livewire\Attributes\On;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('components.layouts.app', ['title' => 'Clubs'])]
class IndexClub extends Component {

    use WithPagination;

    public string $search = '';
    public int $perPage = 10;

    public function mount(): void {
        $this->authorize('viewAny', Club::class);
    }

    #[On('club-updated')]
    public function refreshClubs(): void {}

    public function updatedSearch(): void {
        $this->resetPage();
    }

    public function resetFilters(): void {
        $this->reset('search');
        $this->resetPage();
    }

    public function render(ClubService $clubService): View {
        return view('livewire.clubs.index-club', [
            'clubs' => $clubService->paginate([
                'search' => $this->search,
            ], $this->perPage),
        ]);
    }
}
