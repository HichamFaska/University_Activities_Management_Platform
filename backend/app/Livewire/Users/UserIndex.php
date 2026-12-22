<?php

namespace App\Livewire\Users;

use App\Models\User;
use App\Services\RoleService;
use App\Services\UserService;
use Flux\Flux;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Layout;
use Livewire\Attributes\On;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('components.layouts.app', ['title' => 'Utilisateurs'])]
class UserIndex extends Component {

    use WithPagination;

    public string $term = '';
    public ?int $roleId = null;
    public ?bool $isActive = null;
    public ?bool $isVerified = null;
    public int $perPage = 10;

    public function mount(): void {
        $this->authorize('viewAny', User::class);
    }

    #[On('user-updated')]
    public function refreshUsers(): void {}

    public function updated(): void {
        $this->resetPage();
    }

    public function resetFilters(): void {
        $this->reset(['term', 'roleId', 'isActive', 'isVerified']);
        $this->resetPage();
    }

    public function toggleStatus(User $user, UserService $userService): void {
        if ($user->is(auth()->user())) {
            Flux::toast(
                heading: 'Action impossible',
                text: 'Vous ne pouvez pas modifier le statut de votre propre compte.',
                variant: 'warning'
            );

            return;
        }

        $this->authorize($user->isActive() ? 'block' : 'unblock', $user);

        $user = $userService->toggleStatus($user);

        Flux::toast(
            heading: $user->isActive() ? 'Compte activé' : 'Compte désactivé',
            text: 'Le compte de '.$user->full_name.' a été '.
                ($user->isActive() ? 'activé.' : 'désactivé.'),
            variant: 'success'
        );
    }

    public function delete(User $user, UserService $userService): void {
        if ($user->is(auth()->user())) {
            Flux::toast(
                heading: 'Suppression impossible',
                text: 'Vous ne pouvez pas supprimer votre propre compte.',
                variant: 'warning'
            );

            return;
        }

        $this->authorize('delete', $user);

        $userService->delete($user);

        Flux::toast(
            heading: 'Utilisateur supprimé',
            text: 'Le compte de '.$user->full_name.' a été supprimé.',
            variant: 'success'
        );
    }

    public function render(UserService $userService, RoleService $roleService): View {
        return view('livewire.users.user-index', [
            'users' => $userService->paginate([
                'term' => $this->term,
                'role_id' => $this->roleId,
                'is_active' => $this->isActive,
                'is_verified' => $this->isVerified,
            ], $this->perPage),

            'roles' => $roleService->index(),
        ]);
    }
}
