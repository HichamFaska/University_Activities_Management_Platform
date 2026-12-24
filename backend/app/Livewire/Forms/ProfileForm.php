<?php

namespace App\Livewire\Forms;

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Livewire\Form;

class ProfileForm extends Form {

    public string $first_name = '';
    public string $last_name = '';
    public string $phone = '';
    public ?int $filiere_id = null;

    public function setUser(User $user): void {
        $this->first_name = $user->first_name;
        $this->last_name = $user->last_name;
        $this->phone = $user->phone ?? '';
        $this->filiere_id = $user->isStudent() ? $user->student?->filiere_id : null;
    }

    protected function rules(): array {
        return [
            'first_name' => ['required', 'string', 'max:50'],
            'last_name' => ['required', 'string', 'max:50'],
            'phone' => ['nullable', 'string', 'max:30', Rule::unique('users', 'phone')->ignore(Auth::id())],
            'filiere_id' => [
                Rule::requiredIf(fn (): bool => Auth::user()->isStudent()),
                'nullable',
                'integer',
                Rule::exists('filieres', 'id'),
            ],
        ];
    }

    protected function validationAttributes(): array {
        return [
            'first_name' => 'prénom',
            'last_name' => 'nom',
            'phone' => 'téléphone',
            'filiere_id' => 'filière',
        ];
    }

    protected function messages(): array {
        return [
            'required' => 'Le champ :attribute est obligatoire.',
            'string' => 'Le champ :attribute doit être une chaîne de caractères.',
            'max' => 'Le champ :attribute ne peut pas dépasser :max caractères.',
            'phone.unique' => 'Ce numéro de téléphone est déjà utilisé.',
            'filiere_id.required' => 'Veuillez sélectionner une filière.',
            'filiere_id.exists' => 'La filière sélectionnée est invalide.',
        ];
    }
}
