<?php

namespace App\Livewire\Forms;

use App\Models\Role;
use Illuminate\Validation\Rule;
use Livewire\Form;

class CreateRoleForm extends Form {

    public string $name = '';
    public string $description = '';

    protected function rules(): array {
        return [
            'name' => ['required', 'string', 'max:255', Rule::unique(Role::class, 'name')],
            'description' => ['nullable', 'string', 'max:1000'],
        ];
    }

    protected function validationAttributes(): array {
        return [
            'name' => 'nom du rôle',
            'description' => 'description',
        ];
    }

    protected function messages(): array {
        return [
            'required' => 'Le champ :attribute est obligatoire.',
            'string' => 'Le champ :attribute doit être une chaîne de caractères.',
            'max' => 'Le champ :attribute ne peut pas dépasser :max caractères.',
            'name.unique' => 'Un rôle portant ce nom existe déjà.',
        ];
    }
}
