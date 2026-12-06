<?php

namespace App\Livewire\Auth;

use App\Livewire\Forms\ForgotPasswordForm;
use Illuminate\Support\Facades\Password;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('components.layouts.guest', ['title' => 'Mot de passe oublié'])]
class ForgotPassword extends Component {

    public ForgotPasswordForm $form;

    public function sendResetLink(): void {
        $status = $this->form->sendResetLink();

        if ($status === Password::RESET_LINK_SENT) {
            session()->flash('success', 'Si cette adresse e-mail est associée à un compte, un lien de réinitialisation vient de lui être envoyé.');
            $this->redirectRoute('password.request');

            return;
        }

        session()->flash('error', 'Impossible d’envoyer un lien. Vérifiez l’adresse e-mail ou réessayez plus tard.');
        $this->redirectRoute('password.request');
    }

    public function render() {
        return view('livewire.auth.forgot-password');
    }
}
