<?php

namespace App\Livewire\Auth;

use App\Services\AuthService;
use App\Livewire\Forms\LoginForm;
use Flux\Flux;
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
            Flux::toast(text: $exception->validator->errors()->first(), variant: 'danger');

            return;
        }

        Flux::toast(text: 'Connexion réussie. Bienvenue !', variant: 'success');
        $this->redirectIntended(default: route('dashboard'), navigate: true);
    }

    public function render(){

        return view('livewire.auth.login');
    }
}
