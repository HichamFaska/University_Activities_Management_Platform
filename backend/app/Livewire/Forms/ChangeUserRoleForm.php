<?php

namespace App\Livewire\Forms;

use App\Models\User;
use Illuminate\Validation\Rule;
use Livewire\Form;

class ChangeUserRoleForm extends Form {

    public ?int $roleId = null;
    public string $confirmation = '';
    public string $userName = '';

    public function setUser(User $user): void {
        $this->roleId = $user->role_id;
        $this->userName = $user->full_name;
    }

    protected function rules(): array {
        return [
            'roleId' => ['required', 'integer', 'exists:roles,id'],
            'confirmation' => ['required', 'string', Rule::in([$this->userName])],
        ];
    }

    protected function validationAttributes(): array {
        return [
            'roleId' => 'rôle',
            'confirmation' => 'confirmation',
        ];
    }

    protected function messages(): array {
        return [
            'roleId.required' => 'Veuillez sélectionner un rôle.',
            'roleId.integer' => 'Le rôle sélectionné est invalide.',
            'roleId.exists' => 'Le rôle sélectionné est invalide.',
            'confirmation.required' => 'Veuillez saisir le nom complet de l’utilisateur.',
            'confirmation.string' => 'Le nom saisi est invalide.',
            'confirmation.in' => 'Le nom saisi ne correspond pas à celui de l’utilisateur.',
        ];
    }
}
