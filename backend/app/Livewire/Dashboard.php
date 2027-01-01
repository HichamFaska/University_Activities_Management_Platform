<?php

namespace App\Livewire;

use Flux\Flux;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithPagination;
use App\Services\DashboardService;


#[Layout('components.layouts.app', ['title' => 'Tableau de bord'])]
class Dashboard extends Component {

    use WithPagination;

    public bool $needsFiliere = false;

    public string $search = '';

    public int $perPage = 10;

    public function updatedSearch(): void {
        $this->resetPage();
    }

    public function mount(): void {
        if (session()->has('verified')) {
            Flux::toast(
                text: session('verified'),
                variant: 'success',
            );
        }

        $user = auth()->user();

        $this->needsFiliere = $user->isStudent() && ! $user->student?->filiere_id;
    }


    public function render(DashboardService $dashboardService) {
         return view('livewire.dashboard', [
            'totalUsers' => $dashboardService->totalUsers(),
            'activitiesThisYear' => $dashboardService->activitiesThisYear(),
            'topEvents' => $dashboardService->topEvents(),
            'upcomingEvents' => $dashboardService->upcomingEvents(),
            'topClubs' => $dashboardService->topClubs(),
            'activities' => $dashboardService->activitiesTable([
                'search' => $this->search,
            ], $this->perPage),
        ]);
    }
}
