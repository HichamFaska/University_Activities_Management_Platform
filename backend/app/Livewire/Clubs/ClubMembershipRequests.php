<?php

namespace App\Livewire\Clubs;

use App\Models\Club;
use App\Services\MemberService;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Layout;
use Livewire\Attributes\On;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('components.layouts.app', ['title' => 'Demandes d’adhésion'])]
class ClubMembershipRequests extends Component {

    use WithPagination;

    public Club $club;
    public string $search = '';

    public function mount(Club $club): void {
        $this->authorize('viewMembershipRequests', $club);

        $this->club = $club;
    }

    public function updatedSearch(): void {
        $this->resetPage();
    }

    #[On('membership-updated')]
    public function refreshRequests(): void {}

    public function render(MemberService $memberService): View {
        return view('livewire.clubs.club-membership-requests', [
            'requests' => $memberService->pendingRequests($this->club, [
                'search' => $this->search,
            ]),
        ]);
    }
}
