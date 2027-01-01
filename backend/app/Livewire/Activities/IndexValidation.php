<?php

namespace App\Livewire\Activities;

use App\Models\Activity;
use App\Services\ActivityService;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Layout;
use Livewire\Attributes\On;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('components.layouts.app', ['title' => 'Validations'])]
class IndexValidation extends Component {

    use WithPagination;

    public int $perPage = 10;

    public function mount(): void {
        $this->authorize('viewValidation', Activity::class);
    }

    #[On('activity-updated')]
    public function refreshActivities(): void {}

    public function render(ActivityService $activityService): View {
        return view('livewire.activities.index-validation', [
            'activities' => $activityService->paginateAwaitingValidation(
                $this->perPage,
            ),
        ]);
    }
}
