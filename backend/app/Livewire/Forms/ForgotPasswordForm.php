<?php

namespace App\Livewire\Forms;

use Illuminate\Support\Facades\Password;
use Livewire\Form;

class ForgotPasswordForm extends Form {

    public string $email = '';

    protected function rules(): array {

        return ['email' => ['required', 'email']];
    }

    protected function validationAttributes(): array {
        return ['email' => 'adresse e-mail'];
    }

    protected function messages(): array {
        return [
            'required' => 'Le champ :attribute est obligatoire.',
            'email' => 'Veuillez saisir une adresse e-mail valide.',
        ];
    }

    public function sendResetLink(): string {
        $validated = $this->validate();

        return Password::sendResetLink($validated);
    }
}
