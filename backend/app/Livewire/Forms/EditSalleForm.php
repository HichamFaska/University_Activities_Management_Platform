<?php

namespace App\Livewire\Forms;

use App\Enums\SalleType;
use App\Models\Salle;
use Illuminate\Validation\Rule;
use Livewire\Form;

class EditSalleForm extends Form {

    public Salle $salle;

    public string $name = '';
    public string $code = '';
    public string $type = '';
    public string $capacity = '';
    public string $location = '';
    public string $description = '';
    public bool $is_available = true;

    public function setSalle(Salle $salle): void {
        $this->salle = $salle;
        $this->name = $salle->name;
        $this->code = $salle->code ?? '';
        $this->type = $salle->type->value;
        $this->capacity = (string) ($salle->capacity ?? '');
        $this->location = $salle->location ?? '';
        $this->description = $salle->description ?? '';
        $this->is_available = (bool) $salle->is_available;
    }

    protected function rules(): array {
        return [
            'name' => [
                'required',
                'string',
                'max:255',
            ],

            'code' => [
                'nullable',
                'string',
                'max:50',
                Rule::unique('salles', 'code')
                    ->ignore($this->salle),
            ],

            'type' => [
                'required',
                Rule::enum(SalleType::class),
            ],

            'capacity' => [
                'nullable',
                'integer',
                'min:1',
                'max:100000',
            ],

            'location' => [
                'nullable',
                'string',
                'max:255',
            ],

            'description' => [
                'nullable',
                'string',
                'max:2000',
            ],

            'is_available' => [
                'boolean',
            ],
        ];
    }

    protected function messages(): array {
        return [
            'name.required' => 'Le nom de la salle est obligatoire.',
            'name.max' => 'Le nom ne doit pas dépasser 255 caractères.',

            'code.unique' => 'Ce code est déjà utilisé par une autre salle.',
            'code.max' => 'Le code ne doit pas dépasser 50 caractères.',

            'type.required' => 'Le type de salle est obligatoire.',
            'type.enum' => 'Le type de salle sélectionné est invalide.',

            'capacity.integer' => 'La capacité doit être un nombre entier.',
            'capacity.min' => 'La capacité doit être au moins 1.',
            'capacity.max' => 'La capacité ne doit pas dépasser 100000.',

            'location.max' => 'La localisation ne doit pas dépasser 255 caractères.',
            'description.max' => 'La description ne doit pas dépasser 2000 caractères.',
        ];
    }
}
