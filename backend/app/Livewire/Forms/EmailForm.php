<?php

namespace App\Livewire\Forms;

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Livewire\Form;

class EmailForm extends Form {

    public string $email = '';
    public string $current_password = '';

    public function setUser(User $user): void {
        $this->email = $user->email;
    }

    protected function rules(): array {
        return [
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique(User::class, 'email')->ignore(Auth::id()),
            ],
            'current_password' => ['required', 'string', 'current_password'],
        ];
    }

    protected function validationAttributes(): array {
        return [
            'email' => 'adresse e-mail',
            'current_password' => 'mot de passe actuel',
        ];
    }

    protected function messages(): array {
        return [
            'required' => 'Le champ :attribute est obligatoire.',
            'string' => 'Le champ :attribute doit être une chaîne de caractères.',
            'max' => 'Le champ :attribute ne peut pas dépasser :max caractères.',
            'email' => 'Veuillez saisir une adresse e-mail valide.',
            'email.unique' => 'Cette adresse e-mail est déjà utilisée.',
            'current_password' => 'Le mot de passe actuel est incorrect.',
        ];
    }
}
