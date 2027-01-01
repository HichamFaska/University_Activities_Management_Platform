<?php

namespace App\Services;

use App\Enums\ActivityStatus;
use App\Enums\ReservationStatus;
use App\Events\ReservationApproved;
use App\Events\ReservationCancelled;
use App\Events\ReservationRejected;
use App\Events\ReservationRequested;
use App\Models\Reservation;
use App\Models\Salle;
use App\Models\User;
use Carbon\CarbonInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Validation\ValidationException;

class ReservationService {

    public function paginate(array $filters = [], int $perPage = 10): LengthAwarePaginator {
        return Reservation::query()
            ->with(['salle', 'activity', 'requester', 'decider'])
            ->whereHas('salle')
            ->whereHas('activity')
            ->whereHas('requester')
            ->ofStatus(ReservationStatus::APPROVED)
            ->search($filters['search'] ?? null)
            ->orderByDesc('created_at')
            ->paginate($perPage);
    }

    public function paginateAwaitingValidation(int $perPage = 10): LengthAwarePaginator {
        return Reservation::query()
            ->with(['salle', 'activity', 'requester'])
            ->whereHas('salle')
            ->whereHas('requester')
            ->ofStatus(ReservationStatus::PENDING)
            ->whereHas('activity', fn ($query) => $query->where('status', ActivityStatus::VALIDATED))
            ->orderByDesc('created_at')
            ->paginate($perPage);
    }

    public function create(array $data, User $requester): Reservation {
        $start = $data['start_at'];
        $end = $data['end_at'];
        $salle = Salle::query()->findOrFail($data['salle_id']);

        $this->ensureAvailability($salle, $start, $end);

        $reservation = Reservation::create([
            'salle_id' => $salle->id,
            'activity_id' => $data['activity_id'],
            'requested_by' => $requester->id,
            'motif' => $data['motif'] ?? null,
            'start_at' => $start,
            'end_at' => $end,
            'status' => ReservationStatus::PENDING,
        ]);

        $reservation->load(['salle', 'activity', 'requester']);

        if ($reservation->hasValidatedActivity()) {
            ReservationRequested::dispatch($reservation);
        }

        return $reservation;
    }

    public function update(Reservation $reservation, array $data): Reservation {
        $start = $data['start_at'];
        $end = $data['end_at'];
        $salle = Salle::query()->findOrFail($data['salle_id']);

        $this->ensureAvailability($salle, $start, $end, $reservation->id);

        $reservation->update([
            'salle_id' => $salle->id,
            'motif' => $data['motif'] ?? null,
            'start_at' => $start,
            'end_at' => $end,
        ]);

        return $reservation;
    }

    public function cancel(Reservation $reservation, ?User $cancelledBy = null): Reservation {
        $reservation->update([
            'status' => ReservationStatus::CANCELLED,
            'decided_at' => now(),
        ]);

        $reservation = $reservation->load(['salle', 'activity', 'requester']);

        ReservationCancelled::dispatch($reservation, $cancelledBy);

        return $reservation;
    }

    public function approve(Reservation $reservation, User $decider, string $comment): Reservation {
        $reservation->update([
            'status' => ReservationStatus::APPROVED,
            'decided_by' => $decider->id,
            'decision_comment' => $comment,
            'decided_at' => now(),
        ]);

        $reservation = $reservation->load(['salle', 'activity', 'requester', 'decider']);

        ReservationApproved::dispatch($reservation);

        return $reservation;
    }

    public function reject(Reservation $reservation, User $decider, string $comment): Reservation {
        $reservation->update([
            'status' => ReservationStatus::REJECTED,
            'decided_by' => $decider->id,
            'decision_comment' => $comment,
            'decided_at' => now(),
        ]);

        $reservation = $reservation->load(['salle', 'activity', 'requester', 'decider']);

        ReservationRejected::dispatch($reservation);

        return $reservation;
    }

    private function ensureAvailability(Salle $salle, CarbonInterface $start, CarbonInterface $end, ?int $ignoreReservationId = null): void {
        if (! $salle->isAvailable()) {
            throw ValidationException::withMessages([
                'form.salle_id' => 'Cette salle n\'est pas disponible.',
            ]);
        }

        if ($this->hasConflict($salle->id, $start, $end, $ignoreReservationId)) {
            throw ValidationException::withMessages([
                'form.start_at' => 'Cette salle est déjà réservée sur ce créneau.',
            ]);
        }
    }

    public function hasConflict( int $salleId, CarbonInterface $start, CarbonInterface $end, ?int $ignoreReservationId = null ): bool {

        return Reservation::query()
            ->where('salle_id', $salleId)
            ->active()
            ->overlapping($start, $end)
            ->when($ignoreReservationId, fn ($query) => $query->whereKeyNot($ignoreReservationId))
            ->exists();
    }
}
