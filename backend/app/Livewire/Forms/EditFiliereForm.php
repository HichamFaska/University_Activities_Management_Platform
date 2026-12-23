<?php

namespace App\Livewire\Forms;

use App\Models\Filiere;
use Illuminate\Validation\Rule;
use Livewire\Form;

class EditFiliereForm extends Form {

    public Filiere $filiere;

    public string $name = '';
    public string $code = '';
    public string $description = '';

    public function setFiliere(Filiere $filiere): void {
        $this->filiere = $filiere;
        $this->name = $filiere->name;
        $this->code = $filiere->code;
        $this->description = $filiere->description ?? '';
    }

    protected function rules(): array {
        return [
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('filieres', 'name')
                    ->ignore($this->filiere),
            ],

            'code' => [
                'required',
                'string',
                'max:20',
                Rule::unique('filieres', 'code')
                    ->ignore($this->filiere),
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
