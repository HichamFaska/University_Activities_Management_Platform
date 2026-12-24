<?php

namespace App\Livewire\Forms;

use Illuminate\Validation\Rules\Password as PasswordRule;
use Livewire\Form;

class AcceptInvitationForm extends Form {

    public string $password = '';
    public string $password_confirmation = '';

    protected function rules(): array {
        return [
            'password' => [
                'required',
                'string',
                PasswordRule::min(8)->mixedCase()->numbers()->symbols(),
                'confirmed',
            ],
        ];
    }

    protected function validationAttributes(): array {
        return [
            'password' => 'mot de passe',
            'password_confirmation' => 'confirmation du mot de passe',
        ];
    }

    protected function messages(): array {
        return [
            'required' => 'Le champ :attribute est obligatoire.',
            'password.min' => 'Le mot de passe doit contenir au moins :min caractères.',
            'password.mixed' => 'Le mot de passe doit contenir une majuscule et une minuscule.',
            'password.numbers' => 'Le mot de passe doit contenir au moins un chiffre.',
            'password.symbols' => 'Le mot de passe doit contenir au moins un symbole.',
            'password.confirmed' => 'La confirmation du mot de passe ne correspond pas.',
        ];
    }
}
