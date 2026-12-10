<?php

namespace App\Livewire\Profile;

use App\Livewire\Forms\EmailForm;
use App\Services\ProfileService;
use Flux\Flux;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class UpdateEmail extends Component {

    public EmailForm $form;

    public function mount(): void {
        $this->form->setUser(Auth::user());
    }

    public function save(ProfileService $profileService): void {
        $validated = $this->form->validate();

        $profileService->updateEmail(Auth::user(), $validated['email']);

        $this->form->reset('current_password');

        Flux::toast(text: 'Votre adresse e-mail a été mise à jour.', variant: 'success');

        $this->redirectRoute('profile', navigate: true);
    }

    public function render() {
        return view('livewire.profile.update-email');
    }
}
