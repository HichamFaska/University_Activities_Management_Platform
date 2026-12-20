<?php

namespace App\Livewire\Clubs\Forms;

use Livewire\Form;

class UpdateClubContactForm extends Form {

    public string $website = '';

    protected function rules(): array {
        return [
            'website' => ['nullable', 'url', 'max:255'],
        ];
    }

    protected function validationAttributes(): array {
        return [
            'website' => 'site web',
        ];
    }

    protected function messages(): array {
        return [
            'website.url' => 'Le site web doit être une URL valide.',
        ];
    }
}
