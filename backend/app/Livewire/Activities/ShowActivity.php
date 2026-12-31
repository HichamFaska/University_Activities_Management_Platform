<?php

namespace App\Livewire\Activities;

use App\Models\Activity;
use App\Services\ActivityService;
use Flux\Flux;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Gate;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('components.layouts.app', ['title' => 'Détails de l\'activité'])]
class ShowActivity extends Component {

    public Activity $activity;

    public function mount(Activity $activity): void {
        $this->authorize('view', $activity);

        $this->activity = $activity->load(['user', 'clubs']);
    }

    public function submit(ActivityService $activityService): void {
        $this->authorize('submit', $this->activity);

        $this->activity = $activityService->submit($this->activity);

        Flux::toast(
            heading: 'Activité soumise',
            text: 'L\'activité a été soumise pour validation.',
            variant: 'success'
        );

        $this->dispatch('activity-updated');
    }

    public function resubmit(ActivityService $activityService): void {
        $this->authorize('resubmit', $this->activity);

        $this->activity = $activityService->resubmit($this->activity);

        Flux::toast(
            heading: 'Activité resoumise',
            text: 'L\'activité a été resoumise pour validation.',
            variant: 'success'
        );

        $this->dispatch('activity-updated');
    }

    public function archive(ActivityService $activityService): void {
        if (Gate::denies('archive', $this->activity)) {
            Flux::toast(
                heading: 'Action impossible',
                text: 'Seule une activité validée et terminée peut être archivée.',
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
        return view('livewire.activities.show-activity', [
            'reservations' => $this->activity->reservations()
                ->with(['salle', 'requester', 'decider'])
                ->orderBy('start_at')
                ->get()
                ->filter(fn ($reservation) => auth()->user()->can('view', $reservation)),
        ]);
    }
}
