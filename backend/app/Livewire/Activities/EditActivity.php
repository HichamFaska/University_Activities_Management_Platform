<?php

namespace App\Livewire\Activities;

use App\Livewire\Forms\UpdateActivityForm;
use App\Models\Activity;
use App\Models\Club;
use App\Services\ActivityService;
use App\Services\FileStorageService;
use Flux\Flux;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithFileUploads;

#[Layout('components.layouts.app', ['title' => 'Modifier une activité'])]
class EditActivity extends Component {

    use WithFileUploads;

    public Activity $activity;

    public UpdateActivityForm $form;

    public function mount(Activity $activity): void {
        $this->activity = $activity->load(['user', 'clubs']);

        $this->form->fill([
            'title' => $activity->title,
            'description' => $activity->description ?? '',
            'registration_starts_at' => $activity->registration_starts_at?->format('Y-m-d\TH:i'),
            'registration_ends_at' => $activity->registration_ends_at?->format('Y-m-d\TH:i'),
            'capacity' => $activity->capacity,
            'start_at' => $activity->start_at->format('Y-m-d\TH:i'),
            'end_at' => $activity->end_at?->format('Y-m-d\TH:i'),
            'club_ids' => $activity->clubs->pluck('id')->all(),
        ]);
    }

    public function save(ActivityService $activityService, FileStorageService $fileStorageService): void {
        $this->authorize('update', $this->activity);

        $validated = $this->form->validate();

        $clubIds = $validated['club_ids'];
        $cover = $validated['cover'];

        unset($validated['club_ids'], $validated['cover']);

        if ($cover) {
            $validated['cover_path'] = $fileStorageService->replace(
                $cover,
                $this->activity->cover_path,
                'activities/covers'
            );
        }

        $activityService->update($this->activity, $validated, $clubIds);

        $this->dispatch('activity-updated');

        Flux::toast(
            heading: 'Activité mise à jour',
            text: 'L\'activité a été mise à jour avec succès.',
            variant: 'success'
        );

        $this->redirect(route('activities.show', ['activity' => $this->activity]), navigate: true);
    }

    public function render(): View {
        return view('livewire.activities.edit-activity', [
            'clubs' => Club::query()->orderBy('name')->get(),
        ]);
    }
}
