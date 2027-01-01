<?php

namespace App\Livewire\Reservations;

use App\Models\Reservation;
use App\Services\ReservationService;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Layout;
use Livewire\Attributes\On;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('components.layouts.app', ['title' => 'Validations des réservations'])]
class IndexReservationValidation extends Component {

    use WithPagination;

    public int $perPage = 10;

    public function mount(): void {
        $this->authorize('viewValidation', Reservation::class);
    }

    #[On('reservation-updated')]
    public function refreshReservations(): void {}

    public function render(ReservationService $reservationService): View {
        return view('livewire.reservations.index-reservation-validation', [
            'reservations' => $reservationService->paginateAwaitingValidation(
                $this->perPage,
            ),
        ]);
    }
}
