<?php

namespace App\Livewire\Clubs;

use App\Livewire\Forms\CreateClubForm;
use App\Models\Club;
use App\Services\ClubService;
use App\Services\FileStorageService;
use Flux\Flux;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithFileUploads;

#[Layout('components.layouts.app', ['title' => 'Créer un club'])]
class CreateClub extends Component {

    use WithFileUploads;

    public CreateClubForm $form;

    public function mount(): void {
        $this->authorize('create', Club::class);
    }

    public function save(ClubService $clubService, FileStorageService $fileStorage): void {
        $this->authorize('create', Club::class);

        $validated = $this->form->validate();

        $club = $clubService->create([
            'name' => $validated['name'],
            'acronym' => $validated['acronym'] ?: null,
            'description' => $validated['description'] ?: null,
            'website' => $validated['website'] ?: null,
            'founded_at' => $validated['founded_at'] ?: null,

            'social_links' => array_filter([
                'facebook' => $validated['facebook'],
                'instagram' => $validated['instagram'],
                'whatsapp' => $validated['whatsapp'],
                'linkedin' => $validated['linkedin'],
            ]) ?: null,

            'logo_path' => $this->form->logo
                ? $fileStorage->upload($this->form->logo, 'clubs/logos')
                : null,

            'cover_image_path' => $this->form->cover_image
                ? $fileStorage->upload($this->form->cover_image, 'clubs/covers')
                : null,
        ]);

        $this->form->reset();
        $this->resetValidation();

        Flux::toast(
            heading: 'Club créé',
            text: "Le club {$club->name} a été créé.",
            variant: 'success'
        );

        $this->redirectRoute('clubs.index', navigate: true);
    }

    public function render(): View {
        return view('livewire.clubs.create-club');
    }
}
