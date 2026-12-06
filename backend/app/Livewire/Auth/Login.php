<?php

namespace App\Livewire\Auth;

use App\Services\AuthService;
use App\Livewire\Forms\LoginForm;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('components.layouts.guest', ['title' => 'Connexion'])]
class Login extends Component {

    public LoginForm $form;

    public function login(AuthService $authService): void {
        try {
            $this->form->authenticate($authService);
        } catch (ValidationException $exception) {

            $this->dispatch('toast-show', slots: ['text' => $exception->validator->errors()->first()],
                dataset: ['variant' => 'danger'],
                duration: 5000,
            );

            return;
        }

        session()->flash('success', 'Connexion réussie. Bienvenue !');
        $this->redirectIntended(default: route('dashboard'));
    }

    public function render(){

        return view('livewire.auth.login');
    }
}
