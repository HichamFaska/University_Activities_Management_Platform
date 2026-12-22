<?php

namespace App\Livewire\Clubs;

use App\Livewire\Clubs\Forms\UpdateClubMediaForm;
use App\Models\Club;
use App\Services\ClubService;
use App\Services\FileStorageService;
use Flux\Flux;
use Illuminate\Contracts\View\View;
use Livewire\Component;
use Livewire\WithFileUploads;

class EditClubMedia extends Component {

    use WithFileUploads;

    public Club $club;

    public UpdateClubMediaForm $mediaForm;

    public function mount(Club $club): void {
        $this->authorize('update', $club);

        $this->club = $club;
    }

    public function saveMedia(ClubService $clubService, FileStorageService $fileStorage): void {
        $this->authorize('update', $this->club);

        $this->mediaForm->validate();

        $data = [];

        if ($this->mediaForm->logo) {
            $data['logo_path'] = $fileStorage->replace($this->mediaForm->logo, $this->club->logo_path, 'clubs/logos');
        }

        if ($this->mediaForm->cover_image) {
            $data['cover_image_path'] = $fileStorage->replace($this->mediaForm->cover_image, $this->club->cover_image_path, 'clubs/covers');
        }

        if ($data !== []) {
            $this->club = $clubService->update($this->club, $data);
        }

        $this->mediaForm->reset();
        $this->resetValidation();

        Flux::toast(
            heading: 'Visuels mis à jour',
            text: "Les visuels du club {$this->club->name} ont été mis à jour.",
            variant: 'success'
        );

        $this->dispatch('club-updated');
    }

    public function cancelLogo(): void {
        $this->mediaForm->logo = null;
        $this->resetValidation();
    }

    public function cancelCover(): void {
        $this->mediaForm->cover_image = null;
        $this->resetValidation();
    }

    public function removeLogo(ClubService $clubService, FileStorageService $fileStorage): void {
        $this->authorize('update', $this->club);

        $path = $this->club->logo_path;

        if (! $path) {
            return;
        }

        $this->club = $clubService->update($this->club, [
            'logo_path' => null,
        ]);

        $fileStorage->delete($path);
        $this->resetValidation();

        Flux::toast(
            heading: 'Logo supprimé',
            text: "Le logo du club {$this->club->name} a été supprimé.",
            variant: 'success'
        );

        $this->dispatch('club-updated');
    }

    public function removeCover(ClubService $clubService, FileStorageService $fileStorage): void {
        $this->authorize('update', $this->club);

        $path = $this->club->cover_image_path;

        if (! $path) {
            return;
        }

        $this->club = $clubService->update($this->club, [
            'cover_image_path' => null,
        ]);

        $fileStorage->delete($path);
        $this->resetValidation();

        Flux::toast(
            heading: 'Image de couverture supprimée',
            text: "L'image de couverture du club {$this->club->name} a été supprimée.",
            variant: 'success'
        );

        $this->dispatch('club-updated');
    }

    public function render(): View {
        return view('livewire.clubs.components.club-media-form');
    }
}
