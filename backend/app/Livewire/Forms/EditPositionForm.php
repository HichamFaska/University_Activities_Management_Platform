<?php

namespace App\Livewire\Forms;

use App\Models\Position;
use Illuminate\Validation\Rule;
use Livewire\Form;

class EditPositionForm extends Form {

    public int $positionId;

    public string $name = '';
    public string $description = '';

    public function setPosition(Position $position): void {
        $this->positionId = $position->id;
        $this->name = $position->name;
        $this->description = $position->description ?? '';
    }

    protected function rules(): array {
        return [
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique(Position::class, 'name')->ignore($this->positionId),
            ],
            'description' => ['nullable', 'string', 'max:1000'],
        ];
    }

    protected function validationAttributes(): array {
        return [
            'name' => 'nom du poste',
            'description' => 'description',
        ];
    }

    protected function messages(): array {
        return [
            'required' => 'Le champ :attribute est obligatoire.',
            'string' => 'Le champ :attribute doit être une chaîne de caractères.',
            'max' => 'Le champ :attribute ne peut pas dépasser :max caractères.',
            'name.unique' => 'Un poste portant ce nom existe déjà.',
        ];
    }
}
