<?php

namespace App\Livewire\Forms;

use Livewire\Form;

class ValidationDecisionForm extends Form {
    public string $comments = '';

    protected function rules(): array {
        return [
            'comments' => ['required', 'string', 'max:1000'],
        ];
    }

    protected function validationAttributes(): array {
        return [
            'comments' => 'commentaire',
        ];
    }

    protected function messages(): array {
        return [
            'comments.required' => 'Un commentaire est nécessaire.',
            'comments.max' => 'Le commentaire ne peut pas dépasser 1000 caractères.',
        ];
    }
}
