<?php

namespace App\Livewire\Activities;

use App\Enums\ActivityStatus;
use App\Models\Activity;
use App\Services\ActivityService;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Layout;
use Livewire\Attributes\On;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('components.layouts.app', ['title' => 'Activités'])]
class IndexActivity extends Component {

    use WithPagination;

    public string $search = '';
    public string $status = '';
    public int $perPage = 10;

    public function mount(): void {
        $this->authorize('viewAny', Activity::class);
    }

    #[On('activity-updated')]
    public function refreshActivities(): void {}

    public function updatedSearch(): void {
        $this->resetPage();
    }

    public function updatedStatus(): void {
        $this->resetPage();
    }

    public function resetFilters(): void {
        $this->reset('search', 'status');
        $this->resetPage();
    }

    public function render(ActivityService $activityService): View {
        return view('livewire.activities.index-activity', [
            'activities' => $activityService->paginate([
                'search' => $this->search,
                'status' => $this->status,
            ], $this->perPage),
            'statuses' => ActivityStatus::cases(),
        ]);
    }
}
