<?php

namespace App\Livewire\Profile;

use App\Livewire\Forms\AvatarForm;
use App\Livewire\Forms\ProfileForm;
use App\Services\ProfileService;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithFileUploads;

#[Layout('components.layouts.app', ['title' => 'Mon profil'])]
class EditProfile extends Component {
    
    use WithFileUploads;

    public ProfileForm $form;

    public AvatarForm $avatarForm;

    public function mount(): void {
        $this->form->setUser(Auth::user());
    }

    public function save(ProfileService $profileService): void {
        $validated = $this->form->validate();

        $profileService->update(Auth::user(), $validated);

        session()->flash('success', 'Votre profil a été mis à jour.');

        $this->redirectRoute('profile', navigate: true);
    }

    public function saveAvatar(ProfileService $profileService): void {
        $validated = $this->avatarForm->validate();

        $profileService->updateAvatar(Auth::user(), $validated['avatar']);
        $this->avatarForm->reset();

        session()->flash('success', 'Votre avatar a été mis à jour.');

        $this->redirectRoute('profile', navigate: true);
    }

    public function deleteAvatar(ProfileService $profileService): void {
        $profileService->deleteAvatar(Auth::user());

        session()->flash('success', 'Votre avatar a été supprimé.');

        $this->redirectRoute('profile', navigate: true);
    }

    public function render() {
        return view('livewire.profile.edit-profile');
    }
}
