<?php

namespace App\Livewire\Forms;

use Illuminate\Validation\Rule;
use Livewire\Form;

class CreateFiliereForm extends Form {

    public string $name = '';
    public string $code = '';
    public string $description = '';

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

            'description' => [
                'nullable',
                'string',
                'max:1000',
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

            'description.max' => 'La description ne doit pas dépasser 1000 caractères.',
        ];
    }
}
