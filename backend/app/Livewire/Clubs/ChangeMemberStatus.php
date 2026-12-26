<?php

namespace App\Livewire\Clubs;

use App\Enums\MemberStatus;
use App\Models\Club;
use App\Models\User;
use App\Services\MemberService;
use Flux\Flux;
use Illuminate\Contracts\View\View;
use Illuminate\Validation\Rule;
use Livewire\Component;

class ChangeMemberStatus extends Component {

    public Club $club;
    public User $user;
    public string $status = '';

    public function mount(Club $club, User $user): void {
        $this->club = $club;
        $this->user = $user;

        $membership = $club->users()->where('users.id', $user->id)->first();

        $this->status = (string) ($membership?->pivot?->status ?? '');
    }

    public function updateStatus(MemberService $memberService): void {
        $this->authorize('changeMemberStatus', [$this->club, $this->user]);

        $validated = $this->validate([
            'status' => ['required', Rule::enum(MemberStatus::class)],
        ]);

        $status = MemberStatus::from($validated['status']);
        $modal = 'change-member-status-'.$this->club->id.'-'.$this->user->id;

        if (! $memberService->changeStatus($this->club, $this->user, $status)) {
            $this->modal($modal)->close();

            Flux::toast(
                heading: 'Modification impossible',
                text: 'Cette adhésion n’existe plus ou possède déjà ce statut.',
                variant: 'warning'
            );

            $this->dispatch('membership-updated');

            return;
        }

        $this->modal($modal)->close();

        Flux::toast(
            heading: 'Statut modifié',
            text: 'Le statut de '.$this->user->full_name.' est maintenant « '.$status->label().' ».',
            variant: 'success'
        );

        $this->dispatch('membership-updated');
    }

    public function render(): View {
        return view('livewire.clubs.change-member-status', [
            'statuses' => MemberStatus::cases(),
        ]);
    }
}
