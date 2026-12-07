<?php

namespace App\Livewire\Forms;

use Livewire\Form;

class AvatarForm extends Form {

    public $avatar = null;

    protected function rules(): array {
        return [
            'avatar' => [
                'required',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048',
            ],
        ];
    }

    protected function validationAttributes(): array {
        return [
            'avatar' => 'photo de profil',
        ];
    }

    protected function messages(): array {
        return [
            'avatar.required' => 'Choisissez une photo de profil.',
            'avatar.image' => 'Le fichier doit être une image.',
            'avatar.max' => 'L’image ne peut pas dépasser 2 Mo.',
        ];
    }
}
