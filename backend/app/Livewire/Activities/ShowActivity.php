<?php

namespace App\Livewire\Activities;

use App\Models\Activity;
use App\Services\ActivityService;
use Flux\Flux;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('components.layouts.app', ['title' => 'Détails de l\'activité'])]
class ShowActivity extends Component {

    public Activity $activity;

    public function mount(Activity $activity): void {
        $this->activity = $activity->load(['user', 'clubs']);
    }

    public function submit(ActivityService $activityService): void {
        $this->activity = $activityService->submit($this->activity);

        Flux::toast(
            heading: 'Activité soumise',
            text: 'L\'activité a été soumise pour validation.',
            variant: 'success'
        );

        $this->dispatch('activity-updated');
    }

    public function archive(ActivityService $activityService): void {
        if (! $this->activity->status->canBeArchived()) {
            Flux::toast(
                heading: 'Action impossible',
                text: 'Seule une activité validée peut être archivée.',
                variant: 'danger'
            );

            return;
        }

        $this->activity = $activityService->archive($this->activity);

        Flux::toast(
            heading: 'Activité archivée',
            text: 'L\'activité a été archivée.',
            variant: 'success'
        );

        $this->dispatch('activity-updated');
    }

    public function render(): View {
        return view('livewire.activities.show-activity');
    }
}
