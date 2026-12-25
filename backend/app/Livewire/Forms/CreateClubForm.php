<?php

namespace App\Livewire\Forms;

use App\Enums\UserRole;
use App\Models\Role;
use Illuminate\Database\Query\Builder;
use Illuminate\Validation\Rule;
use Livewire\Form;

class CreateClubForm extends Form {

    public string $name = '';
    public string $acronym = '';
    public string $description = '';
    public string $website = '';
    public string $founded_at = '';

    public string $facebook = '';
    public string $instagram = '';
    public string $whatsapp = '';
    public string $linkedin = '';

    public string $parrainSearch = '';
    public ?int $parrainId = null;

    public $logo = null;
    public $cover_image = null;

    protected function rules(): array {
        return [
            'name' => ['required', 'string', 'max:255'],
            'acronym' => ['nullable', 'string', 'max:30'],
            'description' => ['nullable', 'string', 'max:2000'],
            'website' => ['nullable', 'url', 'max:255'],
            'founded_at' => ['nullable', 'date', 'before_or_equal:today'],

            'facebook' => ['nullable', 'url', 'max:255'],
            'instagram' => ['nullable', 'url', 'max:255'],
            'whatsapp' => ['nullable', 'url', 'max:255'],
            'linkedin' => ['nullable', 'url', 'max:255'],

            'parrainId' => [
                'bail',
                'required',
                'integer',
                Rule::exists('users', 'id')->where(fn (Builder $query) => $query
                    ->where('role_id', $this->parrainRoleId())
                    ->where('is_active', true)
                    ->whereNull('deleted_at')),
                Rule::unique('clubs', 'parrain_id'),
            ],

            'logo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'cover_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
        ];
    }

    protected function validationAttributes(): array {
        return [
            'name' => 'nom du club',
            'acronym' => 'sigle',
            'description' => 'description',
            'website' => 'site web',
            'founded_at' => 'date de fondation',
            'facebook' => 'lien Facebook',
            'instagram' => 'lien Instagram',
            'whatsapp' => 'lien WhatsApp',
            'linkedin' => 'lien LinkedIn',
            'parrainId' => 'marraine ou parrain',
            'logo' => 'logo',
            'cover_image' => 'image de couverture',
        ];
    }

    protected function messages(): array {
        return [
            'name.required' => 'Le nom du club est obligatoire.',
            'website.url' => 'Le site web doit être une URL valide.',
            'founded_at.date' => 'La date de fondation doit être une date valide.',
            'founded_at.before_or_equal' => 'La date de fondation ne peut pas être dans le futur.',
            'parrainId.required' => 'Sélectionnez une marraine ou un parrain.',
            'parrainId.exists' => 'Sélectionnez une marraine ou un parrain actif.',
            'parrainId.unique' => 'Cette personne est déjà marraine ou parrain d’un autre club.',
            'logo.image' => 'Le logo doit être une image.',
            'logo.max' => 'Le logo ne peut pas dépasser 2 Mo.',
            'cover_image.image' => 'L’image de couverture doit être une image.',
            'cover_image.max' => 'L’image de couverture ne peut pas dépasser 4 Mo.',
        ];
    }

    private function parrainRoleId(): ?int {
        return Role::query()
            ->where('name', UserRole::SPONSOR->value)
            ->value('id');
    }
}
