<?php

namespace App\Livewire\Activities;

use App\Models\Activity;
use App\Services\ActivityService;
use Flux\Flux;
use Illuminate\Contracts\View\View;
use Livewire\Component;

class DeleteActivity extends Component {

    public Activity $activity;

    public ?string $redirectTo = null;

    public bool $inMenu = false;

    public bool $showLabel = false;

    public function mount(Activity $activity, ?string $redirectTo = null, bool $inMenu = false, bool $showLabel = false): void {
        $this->activity = $activity;
        $this->redirectTo = $redirectTo;
        $this->inMenu = $inMenu;
        $this->showLabel = $showLabel;
    }

    public function delete(ActivityService $activityService): void {
        $this->authorize('delete', $this->activity);

        $title = $this->activity->title;

        $activityService->delete($this->activity);

        $this->modal('delete-activity-'.$this->activity->id)->close();

        Flux::toast(
            heading: 'Activité supprimée',
            text: "L'activité {$title} a été supprimée.",
            variant: 'success'
        );

        $this->dispatch('activity-updated');

        if ($this->redirectTo) {
            $this->redirectRoute($this->redirectTo, navigate: true);
        }
    }

    public function render(): View {
        return view('livewire.activities.delete-activity');
    }
}
