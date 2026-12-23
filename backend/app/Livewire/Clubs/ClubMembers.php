<?php

namespace App\Livewire\Clubs;

use App\Models\Club;
use App\Services\MemberService;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Layout;
use Livewire\Attributes\On;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('components.layouts.app', ['title' => 'Membres du club'])]
class ClubMembers extends Component {

    use WithPagination;

    public Club $club;
    public string $search = '';

    public function mount(Club $club): void {
        $this->authorize('viewMembers', $club);

        $this->club = $club;
    }

    public function updatedSearch(): void {
        $this->resetPage();
    }

    #[On('member-deleted')]
    #[On('membership-updated')]
    public function refreshMembers(): void {}

    public function render(MemberService $memberService): View {
        return view('livewire.clubs.club-members', [
            'members' => $memberService->paginate($this->club, [
                'search' => $this->search,
            ]),
        ]);
    }
}
