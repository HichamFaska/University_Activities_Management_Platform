<?php

namespace App\Livewire\Clubs\Forms;

use Illuminate\Validation\Rule;
use Livewire\Form;

class CreateMandateForm extends Form {

    public ?int $userId = null;
    public string $userSearch = '';
    public ?int $positionId = null;
    public string $start_at = '';
    public string $end_at = '';

    protected function rules(): array {
        return [
            'userId' => [
                'bail',
                'required',
                'integer',
                Rule::exists('users', 'id')->whereNull('deleted_at'),
            ],
            'positionId' => [
                'bail',
                'required',
                'integer',
                Rule::exists('positions', 'id'),
            ],
            'start_at' => ['bail', 'required', 'date', 'before_or_equal:today'],
            'end_at' => ['bail', 'required', 'date', 'after_or_equal:start_at', 'after_or_equal:today'],
        ];
    }

    protected function validationAttributes(): array {
        return [
            'userId' => 'membre',
            'positionId' => 'poste',
            'start_at' => 'date de début',
            'end_at' => 'date de fin',
        ];
    }

    protected function messages(): array {
        return [
            'userId.required' => 'Sélectionnez un membre.',
            'userId.exists' => 'Sélectionnez un membre valide.',
            'positionId.required' => 'Sélectionnez un poste.',
            'positionId.exists' => 'Sélectionnez un poste valide.',
            'start_at.required' => 'La date de début est obligatoire.',
            'start_at.date' => 'La date de début doit être une date valide.',
            'start_at.before_or_equal' => 'La date de début ne peut pas être dans le futur.',
            'end_at.required' => 'La date de fin est obligatoire.',
            'end_at.date' => 'La date de fin doit être une date valide.',
            'end_at.after_or_equal' => 'La date de fin doit être postérieure ou égale à la date de début et ne peut pas être dans le passé.',
        ];
    }
}
