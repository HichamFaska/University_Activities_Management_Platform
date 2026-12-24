<?php

namespace App\Livewire\Users;

use App\Enums\UserRole;
use App\Livewire\Forms\InviteUserForm;
use App\Models\Role;
use App\Models\User;
use App\Models\UserInvitation;
use App\Services\UserInvitationService;
use App\Services\UserService;
use Flux\Flux;
use Livewire\Component;
use Illuminate\Support\Facades\RateLimiter;

class InviteUser extends Component {

    public InviteUserForm $form;

    public function save(UserService $userService, UserInvitationService $invitationService): void {
        $this->authorize('create', User::class);
        $this->authorize('create', UserInvitation::class);

        $limit = RateLimiter::limiter('invitation-send')(request());
        
        if (RateLimiter::tooManyAttempts($limit->key, $limit->maxAttempts)) {
            Flux::toast(
                heading: 'Limite atteinte',
                text: 'Trop d’invitations envoyées. Réessayez dans '.RateLimiter::availableIn($limit->key).' secondes.',
                variant: 'warning'
            );

            return;
        }

        $validated = $this->form->validate();

        $user = $userService->create($validated);
        $invitationService->invite($user);
        RateLimiter::hit($limit->key, $limit->decaySeconds);

        $this->form->reset();
        $this->resetValidation();

        Flux::modal('invite-user')->close();

        Flux::toast(
            heading: 'Invitation envoyée',
            text: 'Un e-mail d\'invitation a été envoyé à '.$user->email.'.',
            variant: 'success'
        );

        $this->dispatch('user-updated');
    }

    public function render() {
        return view('livewire.users.invite-user', [
            'roles' => Role::query()
                ->where('name', '!=', UserRole::USER->value)
                ->orderBy('name')
                ->get(),
        ]);
    }
}
