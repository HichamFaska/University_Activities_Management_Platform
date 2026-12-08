<?php

namespace App\Livewire\Profile;

use App\Services\AuthService;
use App\Services\ProfileService;
use Flux\Flux;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class DeleteAccount extends Component {

    public string $password = '';

    protected function rules(): array {
        return [
            'password' => ['required', 'string', 'current_password'],
        ];
    }

    protected function messages(): array {
        return [
            'password.required' => 'Saisissez votre mot de passe pour confirmer la suppression de votre compte.',
            'password.current_password' => 'Le mot de passe est incorrect.',
        ];
    }

    protected function validationAttributes(): array {
        return [
            'password' => 'mot de passe',
        ];
    }

    public function delete(ProfileService $profileService, AuthService $authService): void {

        $this->validate();

        $profileService->deleteAccount(Auth::user());

        $authService->logout();

        Flux::toast(text: 'Votre compte a été supprimé.', variant: 'success');

        $this->redirectRoute('login', navigate: true);
    }

    public function render() {
        return view('livewire.profile.delete-account');
    }
}
