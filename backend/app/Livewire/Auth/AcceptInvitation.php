<?php

namespace App\Livewire\Auth;

use App\Livewire\Forms\AcceptInvitationForm;
use App\Services\UserInvitationService;
use Flux\Flux;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('components.layouts.guest', ['title' => 'Activation du compte'])]
class AcceptInvitation extends Component {

    public AcceptInvitationForm $form;

    public string $token = '';
    public string $email = '';
    public bool $invalid = false;

    public function mount(string $token, UserInvitationService $invitationService): void {
        $this->token = $token;

        $invitation = $invitationService->findValid($token);

        if (! $invitation) {
            $this->invalid = true;

            return;
        }

        $this->email = $invitation->user->email;
    }

    public function accept(UserInvitationService $invitationService): void {
        if ($this->invalid) {
            return;
        }

        $validated = $this->form->validate();

        $user = $invitationService->accept($this->token, $validated['password']);

        if (! $user) {
            $this->invalid = true;

            Flux::toast(
                heading: 'Lien invalide',
                text: 'Ce lien d\'invitation n\'est plus valide.',
                variant: 'danger'
            );

            return;
        }

        Flux::toast(
            heading: 'Compte activé',
            text: 'Votre compte a été activé. Vous pouvez maintenant vous connecter.',
            variant: 'success'
        );

        $this->redirectRoute('login', navigate: true);
    }

    public function render() {
        return view('livewire.auth.accept-invitation');
    }
}
