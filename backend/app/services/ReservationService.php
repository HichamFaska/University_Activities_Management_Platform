<?php

namespace App\Services;

use App\Enums\ReservationStatus;
use App\Models\Reservation;
use App\Models\Salle;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class ReservationService
{
    public function paginate(
        array $filters = [],
        int $perPage = 10
    ): LengthAwarePaginator {
        return Reservation::query()
            ->with(['salle', 'user'])
            ->ofStatus($filters['status'] ?? null)
            ->forSalle($filters['salle_id'] ?? null)
            ->forUser($filters['user_id'] ?? null)
            ->latest('start_time')
            ->paginate($perPage);
    }

    public function all(): Collection
    {
        return Reservation::query()
            ->with(['salle', 'user'])
            ->latest('start_time')
            ->get();
    }

    public function find(int $id): Reservation
    {
        return Reservation::query()
            ->with(['salle', 'user'])
            ->findOrFail($id);
    }

    public function create(array $data): Reservation
    {
        return DB::transaction(function () use ($data) {
            $salle = Salle::query()
                ->lockForUpdate()
                ->findOrFail($data['salle_id']);

            $this->ensureSalleAvailable($salle);

            $this->ensureNoConflict(
                $salle->id,
                $data['start_time'],
                $data['end_time']
            );

            $data['status'] = ReservationStatus::PENDING;

            return Reservation::create($data)
                ->load(['salle', 'user']);
        });
    }

    public function update(
        Reservation $reservation,
        array $data
    ): Reservation {
        return DB::transaction(function () use ($reservation, $data) {
            $salle = Salle::query()
                ->lockForUpdate()
                ->findOrFail($data['salle_id']);

            $this->ensureSalleAvailable($salle);

            $this->ensureNoConflict(
                $salle->id,
                $data['start_time'],
                $data['end_time'],
                $reservation->id
            );

            unset($data['status']);

            $reservation->update($data);

            return $reservation->refresh()
                ->load(['salle', 'user']);
        });
    }

    /**
     * Approve a pending reservation.
     */
    public function approve(Reservation $reservation): Reservation
    {
        return DB::transaction(function () use ($reservation) {
            $reservation = Reservation::query()
                ->lockForUpdate()
                ->findOrFail($reservation->id);

            if ($reservation->status !== ReservationStatus::PENDING) {
                throw ValidationException::withMessages([
                    'status' => 'Seules les rÃ©servations en attente peuvent Ãªtre approuvÃ©es.',
                ]);
            }

            $salle = Salle::query()
                ->lockForUpdate()
                ->findOrFail($reservation->salle_id);

            $this->ensureSalleAvailable($salle);

            $this->ensureNoConflict(
                $salle->id,
                $reservation->start_time->format('Y-m-d H:i:s'),
                $reservation->end_time->format('Y-m-d H:i:s'),
                $reservation->id
            );

            $reservation->update([
                'status' => ReservationStatus::APPROVED,
            ]);

            return $reservation->refresh()
                ->load(['salle', 'user']);
        });
    }

    /**
     * Reject a pending reservation.
     */
    public function reject(Reservation $reservation): Reservation
    {
        return DB::transaction(function () use ($reservation) {
            $reservation = Reservation::query()
                ->lockForUpdate()
                ->findOrFail($reservation->id);

            if ($reservation->status !== ReservationStatus::PENDING) {
                throw ValidationException::withMessages([
                    'status' => 'Seules les rÃ©servations en attente peuvent Ãªtre refusÃ©es.',
                ]);
            }

            $reservation->update([
                'status' => ReservationStatus::REJECTED,
            ]);

            return $reservation->refresh()
                ->load(['salle', 'user']);
        });
    }

    public function cancel(Reservation $reservation): Reservation
    {
        if (in_array($reservation->status, [
            ReservationStatus::REJECTED,
            ReservationStatus::CANCELLED,
        ], true)) {
            throw ValidationException::withMessages([
                'status' => 'Cette rÃ©servation ne peut plus Ãªtre annulÃ©e.',
            ]);
        }

        $reservation->update([
            'status' => ReservationStatus::CANCELLED,
        ]);

        return $reservation->refresh();
    }

    private function ensureSalleAvailable(Salle $salle): void
    {
        if (! $salle->isAvailable()) {
            throw ValidationException::withMessages([
                'salle_id' => 'Cette salle est actuellement indisponible.',
            ]);
        }
    }

    private function ensureNoConflict(
        int $salleId,
        string $startTime,
        string $endTime,
        ?int $exceptReservationId = null
    ): void {
        $query = Reservation::query()
            ->where('salle_id', $salleId)
            ->whereNotIn('status', [
                ReservationStatus::REJECTED->value,
                ReservationStatus::CANCELLED->value,
            ])
            ->where('start_time', '<', $endTime)
            ->where('end_time', '>', $startTime);

        if ($exceptReservationId !== null) {
            $query->where('id', '!=', $exceptReservationId);
        }

        if ($query->exists()) {
            throw ValidationException::withMessages([
                'start_time' => 'Cette salle est dÃ©jÃ  rÃ©servÃ©e sur cette pÃ©riode.',
            ]);
        }
    }
}

