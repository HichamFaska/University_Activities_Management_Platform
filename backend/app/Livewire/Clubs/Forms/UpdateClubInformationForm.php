<?php

namespace App\Livewire\Clubs\Forms;

use Livewire\Form;

class UpdateClubInformationForm extends Form {

    public string $name = '';
    public string $acronym = '';
    public string $description = '';
    public string $founded_at = '';

    protected function rules(): array {
        return [
            'name' => ['required', 'string', 'max:255'],
            'acronym' => ['nullable', 'string', 'max:30'],
            'description' => ['nullable', 'string', 'max:2000'],
            'founded_at' => ['nullable', 'date', 'before_or_equal:today'],
        ];
    }

    protected function validationAttributes(): array {
        return [
            'name' => 'nom du club',
            'acronym' => 'sigle',
            'description' => 'description',
            'founded_at' => 'date de fondation',
        ];
    }

    protected function messages(): array {
        return [
            'name.required' => 'Le nom du club est obligatoire.',
            'founded_at.date' => 'La date de fondation doit être une date valide.',
            'founded_at.before_or_equal' => 'La date de fondation ne peut pas être dans le futur.',
        ];
    }
}
