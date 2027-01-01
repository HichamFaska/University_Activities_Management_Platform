<?php

namespace App\Livewire\Reservations;

use App\Livewire\Forms\CreateReservationForm;
use App\Models\Activity;
use App\Models\Reservation;
use App\Models\Salle;
use App\Services\ReservationService;
use Carbon\Carbon;
use Flux\Flux;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('components.layouts.app', ['title' => 'Créer une réservation'])]
class CreateReservation extends Component {

    public CreateReservationForm $form;

    public ?Activity $activity = null;

    public function mount(?Activity $activity = null): void {
        $this->authorize('create', Reservation::class);

        if ($activity) {
            $this->authorize('create', [Reservation::class, $activity]);
            $this->activity = $activity;
            $this->form->activity_id = (string) $activity->id;
        }
    }

    public function save(ReservationService $reservationService): void {
        $this->authorize('create', Reservation::class);

        $validated = $this->form->validate();

        $activity = Activity::query()->findOrFail($validated['activity_id']);
        $this->authorize('create', [Reservation::class, $activity]);

        $reservation = $reservationService->create([
            'activity_id' => $validated['activity_id'],
            'salle_id' => $validated['salle_id'],
            'motif' => $validated['motif'] ?: null,
            'start_at' => Carbon::parse($validated['start_at']),
            'end_at' => Carbon::parse($validated['end_at']),
        ], Auth::user());

        Flux::toast(
            heading: 'Demande envoyée',
            text: 'Votre demande de réservation a été enregistrée.',
            variant: 'success'
        );

        $this->redirect(route('activities.show', $reservation->activity), navigate: true);
    }

    public function render(): View {
        return view('livewire.reservations.create-reservation', [
            'activities' => $this->activity ? collect([$this->activity]) : collect(),
            'salles' => Salle::query()->where('is_available', true)->orderBy('name')->get(),
            'selectedActivity' => $this->activity,
        ]);
    }
}
