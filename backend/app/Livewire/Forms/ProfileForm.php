<?php

namespace App\Livewire\Forms;

use App\Models\User;
use Livewire\Form;

class ProfileForm extends Form {

    public string $first_name = '';
    public string $last_name = '';
    public string $phone = '';

    public function setUser(User $user): void {
        $this->first_name = $user->first_name;
        $this->last_name = $user->last_name;
        $this->phone = $user->phone ?? '';
    }

    protected function rules(): array {
        return [
            'first_name' => ['required', 'string', 'max:50'],
            'last_name' => ['required', 'string', 'max:50'],
            'phone' => ['nullable', 'string', 'max:30'],
        ];
    }

    protected function validationAttributes(): array {
        return [
            'first_name' => 'prénom',
            'last_name' => 'nom',
            'phone' => 'téléphone',
        ];
    }

    protected function messages(): array {
        return [
            'required' => 'Le champ :attribute est obligatoire.',
            'string' => 'Le champ :attribute doit être une chaîne de caractères.',
            'max' => 'Le champ :attribute ne peut pas dépasser :max caractères.',
        ];
    }
}
