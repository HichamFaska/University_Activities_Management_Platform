<?php

namespace App\Livewire\Forms;

use Illuminate\Validation\Rules\Password as PasswordRule;
use Livewire\Form;

class UpdatePasswordForm extends Form {

    public string $current_password = '';
    public string $password = '';
    public string $password_confirmation = '';

    protected function rules(): array {
        return [
            'current_password' => ['required', 'string', 'current_password'],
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
            'current_password' => 'mot de passe actuel',
            'password' => 'nouveau mot de passe',
            'password_confirmation' => 'confirmation du mot de passe',
        ];
    }

    protected function messages(): array {
        return [
            'required' => 'Le champ :attribute est obligatoire.',
            'current_password' => 'Le mot de passe actuel est incorrect.',
            'string' => 'Le champ :attribute doit être une chaîne de caractères.',
            'password.min' => 'Le mot de passe doit contenir au moins :min caractères.',
            'password.mixed' => 'Le mot de passe doit contenir une majuscule et une minuscule.',
            'password.numbers' => 'Le mot de passe doit contenir au moins un chiffre.',
            'password.symbols' => 'Le mot de passe doit contenir au moins un symbole.',
            'password.confirmed' => 'La confirmation du mot de passe ne correspond pas.',
        ];
    }
}
