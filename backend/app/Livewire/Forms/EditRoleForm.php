<?php

namespace App\Livewire\Forms;

use App\Models\Role;
use Illuminate\Validation\Rule;
use Livewire\Form;


class EditRoleForm extends Form {

    public string $name = '';
    public string $description = '';
    public int $roleId;

    public function setRole(Role $role): void {
        $this->roleId = $role->id;
        $this->name = $role->name;
        $this->description = $role->description ?? '';
    }

    protected function rules(): array {
        return [
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique(Role::class, 'name')->ignore($this->roleId),
            ],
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

