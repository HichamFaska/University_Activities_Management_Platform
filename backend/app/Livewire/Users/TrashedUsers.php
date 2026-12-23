<?php

namespace App\Livewire\Users;

use App\Models\User;
use App\Services\UserService;
use Flux\Flux;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Layout;
use Livewire\Attributes\On;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('components.layouts.app', ['title' => 'Corbeille'])]
class TrashedUsers extends Component {

    use WithPagination;

    public string $search = '';

    public function mount(): void {
        $this->authorize('viewAny', User::class);
    }

    #[On('user-restored')]
    public function refreshUsers(): void {}

    public function updatedSearch(): void {
        $this->resetPage();
    }

    public function restore(string $uuid, UserService $userService): void {
        $user = User::onlyTrashed()->where('uuid', $uuid)->firstOrFail();

        $this->authorize('restore', $user);

        $userService->restore($uuid);

        Flux::toast(
            heading: 'Utilisateur restauré',
            text: 'Le compte de '.$user->full_name.' a été restauré.',
            variant: 'success'
        );

        $this->dispatch('user-restored');
        $this->dispatch('user-updated');
    }

    public function forceDelete(string $uuid, UserService $userService): void {
        $user = User::onlyTrashed()->where('uuid', $uuid)->firstOrFail();

        $this->authorize('forceDelete', $user);

        $userService->forceDelete($uuid);

        $this->modal('force-delete-user-'.$uuid)->close();

        Flux::toast(
            heading: 'Utilisateur supprimé définitivement',
            text: 'Le compte de '.$user->full_name.' a été supprimé définitivement.',
            variant: 'success'
        );

        $this->dispatch('user-restored');
        $this->dispatch('user-updated');
    }

    public function render(UserService $userService): View {
        return view('livewire.users.trashed-users', [
            'users' => $userService->trashed([
                'search' => $this->search,
            ]),
        ]);
    }
}
