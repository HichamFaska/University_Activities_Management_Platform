<?php

namespace App\Livewire\Activities;

use App\Livewire\Forms\CreateActivityForm;
use App\Models\Activity;
use App\Models\Club;
use App\Services\ActivityService;
use App\Services\FileStorageService;
use Flux\Flux;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithFileUploads;

#[Layout('components.layouts.app', ['title' => 'Créer une activité'])]
class CreateActivity extends Component {

    use WithFileUploads;

    public CreateActivityForm $form;

    public function save(ActivityService $activityService, FileStorageService $fileStorageService): void {
        $this->authorize('create', Activity::class);

        $validated = $this->form->validate();

        $clubIds = $validated['club_ids'];
        $cover = $validated['cover'];

        unset($validated['club_ids'], $validated['cover']);

        if ($cover) {
            $validated['cover_path'] = $fileStorageService->upload(
                $cover,
                'activities/covers'
            );
        }

        $validated['user_id'] = Auth::id();

        $activity = $activityService->create($validated, $clubIds);

        Flux::toast(
            heading: 'Activité créée',
            text: 'L\'activité a été créée avec succès.',
            variant: 'success'
        );

        $this->redirect(route('activities.show', $activity), navigate: true);
    }

    public function render(): View {
        return view('livewire.activities.create-activity', [
            'clubs' => Club::query()->orderBy('name')->get(),
        ]);
    }
}
