<?php

namespace App\Services;

use App\Models\Club;
use App\Models\Mandate;
use App\Models\Position;
use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class MandateService {

    public function history(Club $club, array $filters = [], int $perPage = 10): LengthAwarePaginator {
        return Mandate::query()
            ->forClub($club)
            ->expired(today())
            ->search($filters['search'] ?? null)
            ->startedInYear($filters['year'] ?? null)
            ->with(['user', 'position'])
            ->orderByDesc('start_at')
            ->orderByDesc('id')
            ->paginate($perPage);
    }

    public function historyYears(Club $club): array {
        return Mandate::query()
            ->forClub($club)
            ->expired(today())
            ->orderByDesc('start_at')
            ->get(['start_at'])
            ->map(fn (Mandate $mandate) => $mandate->start_at->year)
            ->unique()
            ->values()
            ->all();
    }

    public function isActiveMember(Club $club, User $user): bool {
        return User::query()
            ->activeMemberOf($club)
            ->whereKey($user->getKey())
            ->exists();
    }

    public function hasActiveMandate(User $user, ?Mandate $ignore = null): bool {
        $query = Mandate::query()
            ->forUser($user)
            ->active(today());

        if ($ignore) {
            $query->where('id', '!=', $ignore->id);
        }

        return $query->exists();
    }

    public function isPositionOccupied(Club $club, Position $position, ?Mandate $ignore = null): bool {
        $query = Mandate::query()
            ->forClub($club)
            ->forPosition($position)
            ->active(today());

        if ($ignore) {
            $query->where('id', '!=', $ignore->id);
        }

        return $query->exists();
    }

    /**
     * @throws ValidationException
     */
    public function create(Club $club, array $data): Mandate {
        return DB::transaction(function () use ($club, $data) {
            $user = User::query()
                ->lockForUpdate()
                ->findOrFail($data['user_id']);

            $position = Position::query()
                ->lockForUpdate()
                ->findOrFail($data['position_id']);

            $this->ensureCanAssign($club, $user, $position);

            return Mandate::create([
                'user_id' => $user->id,
                'club_id' => $club->id,
                'position_id' => $position->id,
                'start_at' => $data['start_at'],
                'end_at' => $data['end_at'],
            ]);
        });
    }

    /**
     * @throws ValidationException
     */
    public function update(Mandate $mandate, array $data): Mandate {
        return DB::transaction(function () use ($mandate, $data) {
            $user = User::query()
                ->lockForUpdate()
                ->findOrFail($mandate->user_id);

            $position = Position::query()
                ->lockForUpdate()
                ->findOrFail($data['position_id']);

            $lockedMandate = Mandate::query()
                ->lockForUpdate()
                ->findOrFail($mandate->id);

            $club = $lockedMandate->club;

            $this->ensureNoConflicts($club, $user, $position, $lockedMandate);

            $lockedMandate->update([
                'position_id' => $position->id,
                'start_at' => $data['start_at'],
                'end_at' => $data['end_at'],
            ]);

            return $lockedMandate->refresh();
        });
    }

    public function delete(Mandate $mandate): bool {
        return (bool) $mandate->delete();
    }

    /**
     * @throws ValidationException
     */
    private function ensureCanAssign(Club $club, User $user, Position $position): void {
        if (! $this->isActiveMember($club, $user)) {
            throw ValidationException::withMessages([
                'form.userId' => 'Le membre doit être un membre actif du club.',
            ]);
        }

        $this->ensureNoConflicts($club, $user, $position);
    }

    /**
     * @throws ValidationException
     */
    private function ensureNoConflicts(Club $club, User $user, Position $position, ?Mandate $ignore = null): void {
        if ($this->hasActiveMandate($user, $ignore)) {
            throw ValidationException::withMessages([
                'form.userId' => 'Ce membre possède déjà un mandat actif.',
            ]);
        }

        if ($this->isPositionOccupied($club, $position, $ignore)) {
            throw ValidationException::withMessages([
                'form.positionId' => 'Ce poste est déjà occupé.',
            ]);
        }
    }
}
