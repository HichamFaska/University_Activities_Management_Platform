<?php

namespace App\Livewire\Profile;

use App\Livewire\Forms\AvatarForm;
use App\Livewire\Forms\ProfileForm;
use App\Models\Filiere;
use App\Services\ProfileService;
use App\Services\StudentService;
use Flux\Flux;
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
        $this->form->setUser(Auth::user()->load('student'));
    }

    public function save(ProfileService $profileService, StudentService $studentService): void {
        $validated = $this->form->validate();

        $filiereId = $validated['filiere_id'] ?? null;
        unset($validated['filiere_id']);

        $user = Auth::user();

        $profileService->update($user, $validated);

        if ($user->isStudent()) {
            $studentService->syncFiliere($user, $filiereId);
        }

        Flux::toast(text: 'Votre profil a été mis à jour.', variant: 'success');

        $this->redirectRoute('profile', navigate: true);
    }

    public function saveAvatar(ProfileService $profileService): void {
        $validated = $this->avatarForm->validate();

        $profileService->updateAvatar(Auth::user(), $validated['avatar']);
        $this->avatarForm->reset();

        Flux::toast(text: 'Votre avatar a été mis à jour.', variant: 'success');

        $this->redirectRoute('profile', navigate: true);
    }

    public function deleteAvatar(ProfileService $profileService): void {
        $profileService->deleteAvatar(Auth::user());

        Flux::toast(text: 'Votre avatar a été supprimé.', variant: 'success');

        $this->redirectRoute('profile', navigate: true);
    }

    public function render() {
        return view('livewire.profile.edit-profile', [
            'filieres' => Auth::user()->isStudent()
                ? Filiere::orderBy('code')->get()
                : collect(),
        ]);
    }
}
