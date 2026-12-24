<?php

namespace App\Livewire\Users;

use App\Models\User;
use App\Models\UserInvitation;
use App\Services\UserInvitationService;
use Flux\Flux;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Illuminate\Support\Facades\RateLimiter;

#[Layout('components.layouts.app', ['title' => 'Détails de l\'utilisateur'])]
class ShowUser extends Component {

    public User $user;

    public function mount(User $user): void {
        $this->authorize('view', $user);

        $this->user = $user->load(['role', 'student.filiere']);
    }

    public function resendInvitation(UserInvitationService $invitationService): void {
        $this->authorize('create', UserInvitation::class);

        $limit = RateLimiter::limiter('invitation-send')(request());
        
        if (RateLimiter::tooManyAttempts($limit->key, $limit->maxAttempts)) {
            Flux::modal('confirm-resend-invitation')->close();
            Flux::toast(
                heading: 'Limite atteinte',
                text: 'Trop d’invitations envoyées. Réessayez dans '.RateLimiter::availableIn($limit->key).' secondes.',
                variant: 'warning'
            );

            return;
        }

        if ($this->user->email_verified_at !== null) {
            Flux::modal('confirm-resend-invitation')->close();

            Flux::toast(
                heading: 'Action impossible',
                text: 'Ce compte est déjà activé.',
                variant: 'warning'
            );

            return;
        }

        $invitationService->invite($this->user);
        RateLimiter::hit($limit->key, $limit->decaySeconds);

        Flux::modal('confirm-resend-invitation')->close();

        Flux::toast(
            heading: 'Invitation envoyée',
            text: 'Un nouvel e-mail d\'invitation a été envoyé à '.$this->user->email.'.',
            variant: 'success'
        );
    }

    public function revokeInvitation(UserInvitationService $invitationService): void {
        $invitation = $this->activeInvitation();

        if (! $invitation) {
            Flux::modal('confirm-revoke-invitation')->close();

            return;
        }

        $this->authorize('revoke', $invitation);

        $invitationService->revoke($invitation);

        Flux::modal('confirm-revoke-invitation')->close();

        Flux::toast(
            heading: 'Invitation révoquée',
            text: 'Le lien d\'invitation n\'est plus valide.',
            variant: 'success'
        );
    }

    private function activeInvitation(): ?UserInvitation {
        return $this->user->invitations()
            ->whereNull('used_at')
            ->where('expires_at', '>', now())
            ->latest()
            ->first();
    }

    public function render() {
        return view('livewire.users.show-user', [
            'invitation' => $this->activeInvitation(),
        ]);
    }
}
