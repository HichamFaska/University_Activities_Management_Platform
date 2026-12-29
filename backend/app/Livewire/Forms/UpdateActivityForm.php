<?php

namespace App\Livewire\Forms;

use Livewire\Form;

class UpdateActivityForm extends Form {

    public string $title = '';
    public string $description = '';

    public $cover = null;

    public ?string $registration_starts_at = null;
    public ?string $registration_ends_at = null;
    public ?int $capacity = null;

    public string $start_at = '';
    public ?string $end_at = null;

    public array $club_ids = [];

    protected function rules(): array {
        return [
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:5000'],
            'cover' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],

            'registration_starts_at' => ['nullable', 'date'],
            'registration_ends_at' => [
                'nullable',
                'date',
                'after_or_equal:registration_starts_at',
                'before_or_equal:start_at',
            ],

            'capacity' => ['nullable', 'integer', 'min:1'],

            'start_at' => ['required', 'date'],
            'end_at' => ['nullable', 'date', 'after_or_equal:start_at'],

            'club_ids' => ['required', 'array', 'min:1'],
            'club_ids.*' => ['integer', 'distinct', 'exists:clubs,id'],
        ];
    }

    protected function validationAttributes(): array {
        return [
            'title' => 'titre',
            'description' => 'description',
            'cover' => 'image de couverture',
            'registration_starts_at' => 'début des inscriptions',
            'registration_ends_at' => 'fin des inscriptions',
            'capacity' => 'capacité',
            'start_at' => 'date de début',
            'end_at' => 'date de fin',
            'club_ids' => 'clubs organisateurs',
            'club_ids.*' => 'club sélectionné',
        ];
    }

    protected function messages(): array {
        return [
            'title.required' => 'Le titre de l\'activité est obligatoire.',
            'title.string' => 'Le titre doit être une chaîne de caractères.',
            'title.max' => 'Le titre ne peut pas dépasser 255 caractères.',

            'description.string' => 'La description doit être une chaîne de caractères.',
            'description.max' => 'La description ne peut pas dépasser 5000 caractères.',

            'cover.image' => 'Le fichier de couverture doit être une image.',
            'cover.mimes' => 'L\'image doit être au format JPG, JPEG, PNG ou WEBP.',
            'cover.max' => 'L\'image ne peut pas dépasser 4 Mo.',

            'registration_starts_at.date' => 'La date de début des inscriptions est invalide.',

            'registration_ends_at.date' => 'La date de fin des inscriptions est invalide.',
            'registration_ends_at.after_or_equal' => 'La fin des inscriptions doit être postérieure ou égale au début des inscriptions.',
            'registration_ends_at.before_or_equal' => 'Les inscriptions doivent se terminer avant ou au début de l\'activité.',

            'capacity.integer' => 'La capacité doit être un nombre entier.',
            'capacity.min' => 'La capacité doit être d\'au moins 1 participant.',

            'start_at.required' => 'La date de début de l\'activité est obligatoire.',
            'start_at.date' => 'La date de début de l\'activité est invalide.',

            'end_at.date' => 'La date de fin de l\'activité est invalide.',
            'end_at.after_or_equal' => 'La date de fin doit être postérieure ou égale à la date de début de l\'activité.',

            'club_ids.required' => 'Au moins un club organisateur est obligatoire.',
            'club_ids.array' => 'Les clubs organisateurs doivent être une liste.',
            'club_ids.min' => 'Au moins un club organisateur est obligatoire.',
            'club_ids.*.integer' => 'L\'identifiant du club doit être un nombre entier.',
            'club_ids.*.distinct' => 'Un même club ne peut pas être sélectionné plusieurs fois.',
            'club_ids.*.exists' => 'Un des clubs sélectionnés n\'existe pas.',
        ];
    }
}
