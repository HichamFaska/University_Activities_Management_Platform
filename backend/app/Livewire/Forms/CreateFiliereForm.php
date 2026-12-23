<?php

namespace App\Livewire\Forms;

use Illuminate\Validation\Rule;
use Livewire\Form;

class CreateFiliereForm extends Form {

    public string $name = '';
    public string $code = '';

    // AJOUT 1 : description de la filière
    public ?string $description = null;

    protected function rules(): array {
        return [
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('filieres', 'name'),
            ],

            'code' => [
                'required',
                'string',
                'max:20',
                Rule::unique('filieres', 'code'),
            ],

            // AJOUT 2 : validation de la description
            'description' => [
                'nullable',
                'string',
            ],
        ];
    }

    protected function messages(): array {
        return [
            'name.required' => 'Le nom de la filière est obligatoire.',
            'name.unique' => 'Cette filière existe déjà.',
            'name.max' => 'Le nom ne doit pas dépasser 255 caractères.',

            'code.required' => 'Le code de la filière est obligatoire.',
            'code.unique' => 'Ce code existe déjà.',
            'code.max' => 'Le code ne doit pas dépasser 20 caractères.',

            // AJOUT 3 : message de validation
            'description.string' => 'La description doit être un texte.',
        ];
    }
}