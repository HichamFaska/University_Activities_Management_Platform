<?php

namespace App\Livewire\Clubs\Forms;

use App\Enums\UserRole;
use App\Models\Role;
use Illuminate\Database\Query\Builder;
use Illuminate\Validation\Rule;
use Livewire\Form;

class UpdateClubParrainForm extends Form {

    public ?int $clubId = null;
    public ?int $parrainId = null;
    public string $parrainSearch = '';

    protected function rules(): array {
        return [
            'parrainId' => [
                'bail',
                'required',
                'integer',
                Rule::exists('users', 'id')->where(fn (Builder $query) => $query
                    ->where('role_id', $this->parrainRoleId())
                    ->where('is_active', true)
                    ->whereNull('deleted_at')),
                Rule::unique('clubs', 'parrain_id')->ignore($this->clubId),
            ],
        ];
    }

    protected function validationAttributes(): array {
        return [
            'parrainId' => 'marraine ou parrain',
        ];
    }

    protected function messages(): array {
        return [
            'parrainId.required' => 'Sélectionnez une marraine ou un parrain.',
            'parrainId.exists' => 'Sélectionnez une marraine ou un parrain actif.',
            'parrainId.unique' => 'Cette personne est déjà marraine ou parrain d’un autre club.',
        ];
    }

    private function parrainRoleId(): ?int {
        return Role::query()
            ->where('name', UserRole::SPONSOR->value)
            ->value('id');
    }
}
