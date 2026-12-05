<?php

namespace App\Livewire\Auth;

use App\Livewire\Forms\RegisterForm;
use App\Services\AuthService;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('components.layouts.guest', ['title' => 'Inscription'])]
class Register extends Component {

    public RegisterForm $form;

    public function register(AuthService $authService): void {
        $this->form->register($authService);

        session()->flash('success', 'Votre compte a été créé avec succès. Vous pouvez vous connecter.');
        $this->redirectRoute('login');
    }

    public function render() {
        return view('livewire.auth.register');
    }
}
