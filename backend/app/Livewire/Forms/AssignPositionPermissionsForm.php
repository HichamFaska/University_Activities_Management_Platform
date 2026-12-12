<?php

namespace App\Livewire\Forms;

use Livewire\Form;

class AssignPositionPermissionsForm extends Form {

    public array $permissions = [];

    protected function rules(): array {
        return [
            'permissions' => ['array'],
            'permissions.*' => ['integer', 'exists:permissions,id'],
        ];
    }

    protected function validationAttributes(): array {
        return [
            'permissions' => 'permissions',
        ];
    }

    protected function messages(): array {
        return [
            'permissions.array' => 'La sélection de permissions est invalide.',
            'permissions.*.integer' => 'La permission sélectionnée est invalide.',
            'permissions.*.exists' => 'La permission sélectionnée est invalide.',
        ];
    }
}
