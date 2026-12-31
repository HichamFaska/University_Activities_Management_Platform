<?php

namespace App\Livewire\Reservations;

use App\Enums\ReservationStatus;
use App\Models\Reservation;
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

    public function render(): View {
        $reservations = Reservation::query()
            ->with(['salle', 'activity', 'requester', 'decider'])
            ->ofStatus(ReservationStatus::APPROVED)
            ->search($this->search)
            ->orderBy('start_at')
            ->paginate($this->perPage);

        return view('livewire.reservations.index-reservation', [
            'reservations' => $reservations,
        ]);
    }
}
