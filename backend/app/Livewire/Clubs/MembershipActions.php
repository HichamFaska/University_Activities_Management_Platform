<?php

namespace App\Livewire\Clubs;

use App\Models\Club;
use App\Models\User;
use App\Services\MemberService;
use Flux\Flux;
use Illuminate\Contracts\View\View;
use Livewire\Component;

class MembershipActions extends Component {

    public Club $club;
    public User $user;

    public function mount(Club $club, User $user): void {
        $this->club = $club;
        $this->user = $user;
    }

    public function approve(MemberService $memberService): void {
        $this->authorize('approveMembership', $this->club);

        if (! $memberService->approve($this->club, $this->user)) {
            Flux::toast(
                heading: 'Validation impossible',
                text: 'Cette demande d’adhésion n’existe plus.',
                variant: 'warning'
            );

            $this->dispatch('membership-updated');

            return;
        }

        Flux::toast(
            heading: 'Demande acceptée',
            text: $this->user->full_name.' est maintenant membre du club '.$this->club->name.'.',
            variant: 'success'
        );

        $this->dispatch('membership-updated');
    }

    public function reject(MemberService $memberService): void {
        $this->authorize('rejectMembership', $this->club);

        $this->modal('reject-membership-'.$this->club->id.'-'.$this->user->id)->close();

        if (! $memberService->reject($this->club, $this->user)) {
            Flux::toast(
                heading: 'Refus impossible',
                text: 'Cette demande d’adhésion n’existe plus.',
                variant: 'warning'
            );

            $this->dispatch('membership-updated');

            return;
        }

        Flux::toast(
            heading: 'Demande refusée',
            text: 'La demande d’adhésion de '.$this->user->full_name.' a été refusée.',
            variant: 'success'
        );

        $this->dispatch('membership-updated');
    }

    public function render(): View {
        return view('livewire.clubs.membership-actions');
    }
}
