<?php

namespace App\Livewire\Forms;

use App\Models\Reservation;
use Illuminate\Validation\Rule;
use Livewire\Form;

class EditReservationForm extends Form {

    public string $salle_id = '';
    public string $motif = '';
    public string $start_at = '';
    public string $end_at = '';

    public function setReservation(Reservation $reservation): void {
        $this->salle_id = (string) $reservation->salle_id;
        $this->motif = (string) ($reservation->motif ?? '');
        $this->start_at = $reservation->start_at->format('Y-m-d\TH:i');
        $this->end_at = $reservation->end_at->format('Y-m-d\TH:i');
    }

    protected function rules(): array {
        return [
            'salle_id' => [
                'required',
                'integer',
                Rule::exists('salles', 'id')->whereNull('deleted_at'),
            ],

            'motif' => [
                'nullable',
                'string',
                'max:255',
            ],

            'start_at' => [
                'required',
                'date',
            ],

            'end_at' => [
                'required',
                'date',
                'after:start_at',
            ],
        ];
    }

    protected function validationAttributes(): array {
        return [
            'salle_id' => 'salle',
            'motif' => 'motif',
            'start_at' => 'date de début',
            'end_at' => 'date de fin',
        ];
    }

    protected function messages(): array {
        return [
            'salle_id.required' => 'La salle est obligatoire.',
            'salle_id.integer' => 'La salle sélectionnée est invalide.',
            'salle_id.exists' => 'La salle sélectionnée n\'existe pas.',

            'motif.string' => 'Le motif doit être une chaîne de caractères.',
            'motif.max' => 'Le motif ne peut pas dépasser 255 caractères.',

            'start_at.required' => 'La date de début est obligatoire.',
            'start_at.date' => 'La date de début est invalide.',

            'end_at.required' => 'La date de fin est obligatoire.',
            'end_at.date' => 'La date de fin est invalide.',
            'end_at.after' => 'La date de fin doit être postérieure à la date de début.',
        ];
    }
}
