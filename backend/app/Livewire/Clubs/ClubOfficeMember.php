<?php

namespace App\Livewire\Clubs;

use App\Models\Club;
use App\Services\MemberService;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('components.layouts.app', ['title' => 'Bureau du club'])]
class ClubOfficeMember extends Component {

    public Club $club;

    public function mount(Club $club): void {
        $this->authorize('viewMembers', $club);

        $this->club = $club;
    }

    public function render(MemberService $memberService): View {
        return view('livewire.clubs.club-office-member', [
            'members' => $memberService->officeMembers($this->club),
        ]);
    }
}
