<?php

namespace App\Livewire\Activities;

use App\Models\Activity;
use App\Services\ActivityService;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;
use Livewire\Attributes\On;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('components.layouts.app', ['title' => 'Mes activités'])]
class MyActivities extends Component {

    use WithPagination;

    public string $search = '';
    public int $perPage = 10;

    public function mount(): void {
        $this->authorize('create', Activity::class);
    }

    #[On('activity-updated')]
    public function refreshActivities(): void {}

    public function updatedSearch(): void {
        $this->resetPage();
    }

    public function resetFilters(): void {
        $this->reset('search');
        $this->resetPage();
    }

    public function render(ActivityService $activityService): View {
        return view('livewire.activities.my-activities', [
            'activities' => $activityService->paginateMine(
                Auth::user(),
                ['search' => $this->search],
                $this->perPage
            ),
        ]);
    }
}
