<?php

namespace App\Livewire\Reservations;

use App\Livewire\Forms\EditReservationForm;
use App\Models\Reservation;
use App\Models\Salle;
use App\Services\ReservationService;
use Carbon\Carbon;
use Flux\Flux;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('components.layouts.app', ['title' => 'Modifier une réservation'])]
class EditReservation extends Component {

    public Reservation $reservation;

    public EditReservationForm $form;

    public function mount(Reservation $reservation): void {
        $this->authorize('update', $reservation);

        $this->reservation = $reservation;
        $this->form->setReservation($reservation);
    }

    public function save(ReservationService $reservationService): void {
        $this->authorize('update', $this->reservation);

        $validated = $this->form->validate();

        $this->reservation = $reservationService->update($this->reservation, [
            'salle_id' => $validated['salle_id'],
            'motif' => $validated['motif'] ?: null,
            'start_at' => Carbon::parse($validated['start_at']),
            'end_at' => Carbon::parse($validated['end_at']),
        ]);

        Flux::toast(
            heading: 'Réservation modifiée',
            text: 'La demande de réservation a été mise à jour.',
            variant: 'success'
        );

        $this->redirect(route('activities.show', $this->reservation->activity), navigate: true);
    }

    public function render(): View {
        return view('livewire.reservations.edit-reservation', [
            'salles' => Salle::query()
                ->where('is_available', true)
                ->orWhereKey($this->reservation->salle_id)
                ->orderBy('name')
                ->get(),
        ]);
    }
}
