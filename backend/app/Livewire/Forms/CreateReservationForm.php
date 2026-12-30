<?php

namespace App\Livewire\Forms;

use Livewire\Form;

class CreateReservationForm extends Form
{
    public ?int $salle_id = null;

    public string $title = '';

    public ?string $description = null;

    public string $start_time = '';

    public string $end_time = '';

    protected function rules(): array
    {
        return [
            'salle_id' => ['required', 'integer', 'exists:salles,id'],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:2000'],
            'start_time' => ['required', 'date'],
            'end_time' => ['required', 'date', 'after:start_time'],
        ];
    }

    protected function messages(): array
    {
        return [
            'salle_id.required' => 'Veuillez sélectionner une salle.',
            'salle_id.exists' => 'La salle sélectionnée n’existe pas.',
            'title.required' => 'Le titre est obligatoire.',
            'title.max' => 'Le titre ne doit pas dépasser 255 caractères.',
            'start_time.required' => 'La date de début est obligatoire.',
            'start_time.date' => 'La date de début est invalide.',
            'end_time.required' => 'La date de fin est obligatoire.',
            'end_time.after' => 'La date de fin doit être après la date de début.',
        ];
    }

    protected function validationAttributes(): array
    {
        return [
            'salle_id' => 'salle',
            'title' => 'titre',
            'description' => 'description',
            'start_time' => 'date de début',
            'end_time' => 'date de fin',
        ];
    }
}
