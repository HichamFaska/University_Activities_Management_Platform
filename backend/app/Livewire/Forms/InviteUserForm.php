<?php

namespace App\Livewire\Forms;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Validation\Rule;
use Livewire\Form;

class InviteUserForm extends Form {

    public string $first_name = '';
    public string $last_name = '';
    public string $email = '';
    public ?int $role_id = null;

    protected function rules(): array {
        return [
            'first_name' => ['required', 'string', 'max:50'],
            'last_name' => ['required', 'string', 'max:50'],
            'email' => ['required', 'email', 'max:255', Rule::unique(User::class, 'email')],
            'role_id' => [
                'required',
                'integer',
                Rule::exists('roles', 'id')->where(
                    fn ($query) => $query->where('name', '!=', UserRole::USER->value)
                ),
            ],
        ];
    }

    protected function validationAttributes(): array {
        return [
            'first_name' => 'prénom',
            'last_name' => 'nom',
            'email' => 'adresse e-mail',
            'role_id' => 'rôle',
        ];
    }

    protected function messages(): array {
        return [
            'required' => 'Le champ :attribute est obligatoire.',
            'string' => 'Le champ :attribute doit être une chaîne de caractères.',
            'max' => 'Le champ :attribute ne peut pas dépasser :max caractères.',
            'email' => 'Veuillez saisir une adresse e-mail valide.',
            'email.unique' => 'Cette adresse e-mail est déjà utilisée.',
            'role_id.exists' => 'Le rôle sélectionné est invalide.',
        ];
    }
}
