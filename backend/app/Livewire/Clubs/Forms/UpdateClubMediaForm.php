<?php

namespace App\Livewire\Clubs\Forms;

use Livewire\Form;

class UpdateClubMediaForm extends Form {

    public $logo = null;
    public $cover_image = null;

    protected function rules(): array {
        return [
            'logo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'cover_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
        ];
    }

    protected function validationAttributes(): array {
        return [
            'logo' => 'logo',
            'cover_image' => 'image de couverture',
        ];
    }

    protected function messages(): array {
        return [
            'logo.image' => 'Le logo doit être une image.',
            'logo.max' => 'Le logo ne peut pas dépasser 2 Mo.',
            'cover_image.image' => 'L’image de couverture doit être une image.',
            'cover_image.max' => 'L’image de couverture ne peut pas dépasser 4 Mo.',
        ];
    }
}
