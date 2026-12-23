<?php

namespace App\Livewire\Clubs;

use App\Enums\MemberStatus;
use App\Models\Club;
use App\Services\MemberService;
use Flux\Flux;
use Illuminate\Contracts\View\View;
use Livewire\Component;

class RequestMembership extends Component {

    public Club $club;

    public function mount(Club $club): void {
        $this->club = $club;
    }

    public function request(MemberService $memberService): void {
        $this->authorize('requestMembership', $this->club);

        $memberService->request($this->club, auth()->user());

        $this->modal('request-membership-'.$this->club->id)->close();

        Flux::toast(
            heading: 'Demande envoyée',
            text: 'Votre demande d’adhésion à '.$this->club->name.' est en attente de validation.',
            variant: 'success'
        );

        $this->dispatch('membership-requested');
    }

    public function render(): View {
        $membership = auth()->user()
            ->clubs()
            ->where('clubs.id', $this->club->id)
            ->first();

        return view('livewire.clubs.request-membership', [
            'membershipStatus' => $membership
                ? MemberStatus::tryFrom($membership->pivot->status)
                : null,
        ]);
    }
}
