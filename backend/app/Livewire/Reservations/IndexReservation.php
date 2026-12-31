<?php

namespace App\Livewire\Reservations;

use App\Models\Reservation;
use App\Services\ReservationService;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('components.layouts.app', ['title' => 'Réservations approuvées'])]
class IndexReservation extends Component {

    use WithPagination;

    public string $search = '';
    public int $perPage = 10;

    public function mount(): void {
        $this->authorize('viewAny', Reservation::class);
    }

    public function updated(string $property): void {
        if (in_array($property, ['search', 'perPage'], true)) {
            $this->resetPage();
        }
    }

    public function resetFilters(): void {
        $this->reset(['search']);
        $this->resetPage();
    }

    public function render(ReservationService $reservationService): View {
        return view('livewire.reservations.index-reservation', [
            'reservations' => $reservationService->paginate([
                'search' => $this->search,
            ], $this->perPage),
        ]);
    }
}
