<?php

namespace App\Livewire\Clubs\Forms;

use Livewire\Form;

class UpdateClubSocialForm extends Form {

    public string $facebook = '';
    public string $instagram = '';
    public string $whatsapp = '';
    public string $linkedin = '';

    protected function rules(): array {
        return [
            'facebook' => ['nullable', 'url', 'max:255'],
            'instagram' => ['nullable', 'url', 'max:255'],
            'whatsapp' => ['nullable', 'url', 'max:255'],
            'linkedin' => ['nullable', 'url', 'max:255'],
        ];
    }

    protected function validationAttributes(): array {
        return [
            'facebook' => 'lien Facebook',
            'instagram' => 'lien Instagram',
            'whatsapp' => 'lien WhatsApp',
            'linkedin' => 'lien LinkedIn',
        ];
    }
}
