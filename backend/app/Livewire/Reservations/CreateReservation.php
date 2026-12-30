<?php

namespace App\Livewire\Reservations;

use App\Livewire\Forms\CreateReservationForm;
use App\Models\Reservation;
use App\Models\Salle;
use App\Services\ReservationService;
use Flux\Flux;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('components.layouts.app', ['title' => 'Créer une réservation'])]
class CreateReservation extends Component
{
    public CreateReservationForm $form;

    public function mount(): void
    {
        $this->authorize('create', Reservation::class);
    }

    public function save(ReservationService $reservationService): void
    {
        $this->authorize('create', Reservation::class);

        $validated = $this->form->validate();

        $validated['user_id'] = auth()->id();

        $reservation = $reservationService->create($validated);

        $this->form->reset();
        $this->resetValidation();

        Flux::toast(
            heading: 'Réservation créée',
            text: 'Votre demande de réservation a été envoyée.',
            variant: 'success'
        );

        $this->dispatch('reservation-created', reservationId: $reservation->id);

        $this->redirect(route('reservations.index'), navigate: true);
    }

    public function render(): View
    {
        return view('livewire.reservations.create-reservation', [
            'salles' => Salle::query()
                ->where('is_available', true)
                ->orderBy('name')
                ->get(),
        ]);
    }
}
