<?php

namespace App\Livewire\Clubs;

use App\Livewire\Forms\CreateClubForm;
use App\Models\Club;
use App\Models\User;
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
    public ?User $selectedParrain = null;

    public function mount(): void {
        $this->authorize('create', Club::class);
    }

    public function selectParrain(int $userId): void {
        $this->authorize('create', Club::class);

        $parrain = User::query()->availableParrain()->find($userId);

        if (! $parrain) {
            $this->addError(
                'form.parrainId',
                'Cette personne ne peut pas être associée à ce club.'
            );

            return;
        }

        $this->selectedParrain = $parrain;
        $this->form->parrainId = $parrain->id;
        $this->form->parrainSearch = '';
        $this->resetValidation('form.parrainId');
    }

    public function clearParrain(): void {
        $this->selectedParrain = null;
        $this->form->parrainId = null;
        $this->form->parrainSearch = '';
        $this->resetValidation('form.parrainId');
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
            'parrain_id' => $validated['parrainId'] ?? null,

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
        $this->selectedParrain = null;
        $this->resetValidation();

        Flux::toast(
            heading: 'Club créé',
            text: "Le club {$club->name} a été créé.",
            variant: 'success'
        );

        $this->redirectRoute('clubs.index', navigate: true);
    }

    public function render(): View {
        return view('livewire.clubs.create-club', [
            'candidates' => User::query()->availableParrain()
                ->search($this->form->parrainSearch)
                ->orderBy('first_name')
                ->limit(20)
                ->get(),
        ]);
    }
}
