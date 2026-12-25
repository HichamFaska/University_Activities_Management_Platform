<?php

namespace App\Livewire\Clubs;

use App\Livewire\Clubs\Forms\CreateMandateForm;
use App\Models\Club;
use App\Models\Position;
use App\Models\User;
use App\Services\MandateService;
use Flux\Flux;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Livewire\Component;

class AddOfficeMember extends Component {

    public Club $club;
    public CreateMandateForm $form;
    public ?User $selectedMember = null;

    public function mount(Club $club): void {
        $this->authorize('createMandate', $club);

        $this->club = $club;
        $this->form->start_at = today()->toDateString();
    }

    public function selectMember(int $userId): void {
        $this->authorize('createMandate', $this->club);

        $member = $this->eligibleMembers()->find($userId);

        if (! $member) {
            $this->addError(
                'form.userId',
                'Cette personne ne peut pas être ajoutée au bureau.'
            );

            return;
        }

        $this->selectedMember = $member;
        $this->form->userId = $member->id;
        $this->form->userSearch = '';
        $this->resetValidation('form.userId');
    }

    public function clearMember(): void {
        $this->selectedMember = null;
        $this->form->userId = null;
        $this->form->userSearch = '';
        $this->resetValidation('form.userId');
    }

    public function save(MandateService $mandateService): void {
        $this->authorize('createMandate', $this->club);

        $validated = $this->form->validate();

        $mandate = $mandateService->create($this->club, [
            'user_id' => $validated['userId'],
            'position_id' => $validated['positionId'],
            'start_at' => $validated['start_at'],
            'end_at' => $validated['end_at'],
        ]);

        $mandate->load(['user', 'position']);

        $this->modal('add-office-member-'.$this->club->id)->close();

        $this->selectedMember = null;
        $this->form->reset('userId', 'userSearch', 'positionId', 'end_at');
        $this->form->start_at = today()->toDateString();
        $this->resetValidation();

        Flux::toast(
            heading: 'Membre ajouté au bureau',
            text: $mandate->user->full_name.' est désormais '.$mandate->position->name.' du club '.$this->club->name.'.',
            variant: 'success'
        );

        $this->dispatch('office-member-added');
    }

    public function render(): View {
        $positions = Position::query()
            ->whereDoesntHave('mandates', fn ($query) => $query
                ->forClub($this->club)
                ->active(today()))
            ->orderBy('name')
            ->get();

        return view('livewire.clubs.add-office-member', [
            'candidates' => $this->eligibleMembers()
                ->search($this->form->userSearch)
                ->orderBy('first_name')
                ->limit(20)
                ->get(),
            'positions' => $positions,
        ]);
    }

    private function eligibleMembers(): Builder {
        return User::query()
            ->activeMemberOf($this->club)
            ->whereDoesntHave('mandates', fn ($query) => $query->active(today()));
    }
}
