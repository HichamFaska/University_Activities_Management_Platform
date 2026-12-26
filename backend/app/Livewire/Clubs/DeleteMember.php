<?php

namespace App\Livewire\Clubs;

use App\Models\Club;
use App\Models\User;
use App\Services\MemberService;
use Flux\Flux;
use Illuminate\Contracts\View\View;
use Livewire\Component;

class DeleteMember extends Component {

    public Club $club;
    public User $user;

    public function mount(Club $club, User $user): void {
        $this->club = $club;
        $this->user = $user;
    }

    public function delete(MemberService $memberService): void {
        $this->authorize('removeMember', [$this->club, $this->user]);

        if ($memberService->hasUnfinishedMandates($this->club, $this->user)) {
            $this->modal('delete-member-'.$this->club->id.'-'.$this->user->id)->close();

            Flux::toast(
                heading: 'Suppression impossible',
                text: 'Ce membre a un mandat en cours ou à venir. Supprimez ou modifiez d’abord son mandat.',
                variant: 'warning'
            );

            return;
        }

        if (! $memberService->delete($this->club, $this->user)) {
            $this->modal('delete-member-'.$this->club->id.'-'.$this->user->id)->close();

            Flux::toast(
                heading: 'Suppression impossible',
                text: 'Cette adhésion n’existe plus.',
                variant: 'warning'
            );

            return;
        }

        $this->modal('delete-member-'.$this->club->id.'-'.$this->user->id)->close();

        Flux::toast(
            heading: 'Membre supprimé',
            text: $this->user->full_name.' a été retiré du club '.$this->club->name.'.',
            variant: 'success'
        );

        $this->dispatch('member-deleted');
    }

    public function render(): View {
        return view('livewire.clubs.delete-member');
    }
}
