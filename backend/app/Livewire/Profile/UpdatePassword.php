<?php

namespace App\Livewire\Profile;

use App\Livewire\Forms\UpdatePasswordForm;
use App\Services\ProfileService;
use Flux\Flux;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class UpdatePassword extends Component {

    public UpdatePasswordForm $form;

    public function save(ProfileService $profileService): void {

        $validated = $this->form->validate();

        $profileService->updatePassword(Auth::user(), $validated['password']);
        
        $this->form->reset('current_password', 'password', 'password_confirmation');

        Flux::toast(text: 'Votre mot de passe a été mis à jour.', variant: 'success');

        $this->redirectRoute('profile', navigate: true);
    }

    public function render() {
        return view('livewire.profile.update-password');
    }
}
