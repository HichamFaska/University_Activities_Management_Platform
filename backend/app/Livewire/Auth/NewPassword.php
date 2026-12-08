<?php

namespace App\Livewire\Auth;

use App\Livewire\Forms\NewPasswordForm;
use Flux\Flux;
use Illuminate\Support\Facades\Password;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('components.layouts.guest', ['title' => 'Nouveau mot de passe'])]
class NewPassword extends Component {

    public NewPasswordForm $form;

    public function mount(string $token): void {
        $this->form->token = $token;
        $this->form->email = (string) request()->query('email', '');
    }

    public function resetPassword(): void {

        $status = $this->form->resetPassword();

        if ($status === Password::PASSWORD_RESET) {
            $this->redirectRoute('password.updated');

            return;
        }

        Flux::toast(text: 'Impossible de réinitialiser le mot de passe. Vérifiez l’adresse e-mail ou demandez un nouveau lien.', variant: 'danger');
        $this->redirectRoute('password.request', navigate: true);
    }

    public function render() {
        return view('livewire.auth.new-password');
    }
}
