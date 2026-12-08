<?php

namespace App\Livewire\Auth;

use App\Livewire\Forms\RegisterForm;
use App\Services\AuthService;
use Flux\Flux;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('components.layouts.guest', ['title' => 'Inscription'])]
class Register extends Component {

    public RegisterForm $form;

    public function register(AuthService $authService): void {
        $this->form->register($authService);

        Flux::toast(text: 'Votre compte a été créé avec succès. Vous pouvez vous connecter.', variant: 'success');
        $this->redirectRoute('login', navigate: true);
    }

    public function render() {
        return view('livewire.auth.register');
    }
}
