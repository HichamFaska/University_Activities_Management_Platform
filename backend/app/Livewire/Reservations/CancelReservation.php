<?php

namespace App\Livewire\Reservations;

use App\Models\Reservation;
use App\Services\ReservationService;
use Flux\Flux;
use Illuminate\Contracts\View\View;
use Livewire\Component;

class CancelReservation extends Component {

    public Reservation $reservation;

    public function mount(Reservation $reservation): void {
        $this->reservation = $reservation;
    }

    public function cancel(ReservationService $reservationService): void {
        $this->authorize('cancel', $this->reservation);

        $reservationService->cancel($this->reservation, auth()->user());

        $this->modal('cancel-reservation-'.$this->reservation->id)->close();

        Flux::toast(
            heading: 'Réservation annulée',
            text: 'La réservation a été annulée.',
            variant: 'success'
        );

        $this->redirect(route('activities.show', $this->reservation->activity), navigate: true);
    }

    public function render(): View {
        return view('livewire.reservations.cancel-reservation');
    }
}
