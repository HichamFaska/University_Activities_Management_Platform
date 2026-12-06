<?php

namespace App\Livewire\Forms;

use App\Services\AuthService;
use Livewire\Form;

class LoginForm extends Form {

    public string $email = '';
    public string $password = '';
    public bool $remember = false;

    protected function rules(): array {
        return [
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
            'remember' => ['boolean'],
        ];
    }

    protected function validationAttributes(): array {
        return [
            'email' => 'adresse e-mail',
            'password' => 'mot de passe',
            'remember' => 'se souvenir de moi',
        ];
    }

    protected function messages(): array {
        return [
            'required' => 'Le champ :attribute est obligatoire.',
            'email' => 'Veuillez saisir une adresse e-mail valide.',
            'string' => 'Le champ :attribute doit être une chaîne de caractères.',
        ];
    }

    public function authenticate(AuthService $authService): void {
        $validated = $this->validate();

        $authService->login(
            $validated['email'],
            $validated['password'],
            $validated['remember'],
        );
    }
}
