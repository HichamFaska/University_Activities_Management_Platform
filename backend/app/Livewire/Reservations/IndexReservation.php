<?php

namespace App\Livewire\Reservations;

use App\Enums\ReservationStatus;
use App\Models\Reservation;
use App\Models\Salle;
use App\Services\ReservationService;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Layout;
use Livewire\Attributes\On;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('components.layouts.app', ['title' => 'RÃ©servations'])]
class IndexReservation extends Component
{
    use WithPagination;

    public string $status = '';

    public string $salleId = '';

    public int $perPage = 10;

    public function mount(): void
    {
        $this->authorize('viewAny', Reservation::class);
    }

    #[On('reservation-created')]
    #[On('reservation-updated')]
    #[On('reservation-cancelled')]
    #[On('reservation-approved')]
    #[On('reservation-rejected')]
    public function refreshReservations(): void
    {
    }

    public function updated(string $property): void
    {
        if (in_array($property, ['status', 'salleId', 'perPage'], true)) {
            $this->resetPage();
        }
    }

    public function resetFilters(): void
    {
        $this->reset(['status', 'salleId']);
        $this->resetPage();
    }

    public function approve(
        int $reservationId,
        ReservationService $reservationService
    ): void {
        $reservation = $reservationService->find($reservationId);

        $this->authorize('approve', $reservation);

        $reservationService->approve($reservation);

        $this->dispatch('reservation-approved');
    }

    public function reject(
        int $reservationId,
        ReservationService $reservationService
    ): void {
        $reservation = $reservationService->find($reservationId);

        $this->authorize('reject', $reservation);

        $reservationService->reject($reservation);

        $this->dispatch('reservation-rejected');
    }

    public function render(ReservationService $reservationService): View
    {
        return view('livewire.reservations.index-reservation', [
            'reservations' => $reservationService->paginate([
                'status' => $this->status ?: null,
                'salle_id' => $this->salleId ?: null,
            ], $this->perPage),

            'statuses' => ReservationStatus::cases(),

            'salles' => Salle::query()
                ->orderBy('name')
                ->get(),
        ]);
    }
}


