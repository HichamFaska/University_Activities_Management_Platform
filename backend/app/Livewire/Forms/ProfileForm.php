<?php

namespace App\Livewire\Forms;

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Livewire\Form;

class ProfileForm extends Form {

    public string $first_name = '';
    public string $last_name = '';
    public string $email = '';
    public string $phone = '';

    public function setUser(User $user): void {
        $this->first_name = $user->first_name;
        $this->last_name = $user->last_name;
        $this->email = $user->email;
        $this->phone = $user->phone ?? '';
    }

    protected function rules(): array {
        return [
            'first_name' => ['required', 'string', 'max:50'],
            'last_name' => ['required', 'string', 'max:50'],
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique(User::class, 'email')->ignore(Auth::id()),
            ],
            'phone' => ['nullable', 'string', 'max:30'],
        ];
    }

    protected function validationAttributes(): array {
        return [
            'first_name' => 'prénom',
            'last_name' => 'nom',
            'email' => 'adresse e-mail',
            'phone' => 'téléphone',
        ];
    }

    protected function messages(): array {
        return [
            'required' => 'Le champ :attribute est obligatoire.',
            'string' => 'Le champ :attribute doit être une chaîne de caractères.',
            'max' => 'Le champ :attribute ne peut pas dépasser :max caractères.',
            'email' => 'Veuillez saisir une adresse e-mail valide.',
            'email.unique' => 'Cette adresse e-mail est déjà utilisée.',
            'image' => 'Le fichier doit être une image.',
            'avatar.max' => 'L’image ne peut pas dépasser 2 Mo.',
        ];
    }
}
