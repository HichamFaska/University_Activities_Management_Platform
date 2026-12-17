<?php

namespace App\Services;

use App\Enums\MemberStatus;
use App\Models\Club;
use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

class MemberService {

    public function paginate(Club $club, array $filters = [], int $perPage = 15): LengthAwarePaginator {
        $today = today();

        return $club->users()
            ->with(['mandates' => function ($query) use ($club, $today) {
                $query->where('club_id', $club->id)
                    ->active($today)
                    ->with('position');
            }])
            ->search($filters['search'] ?? null)
            ->orderByPivot('join_at', 'desc')
            ->paginate($perPage);
    }

    public function officeMembers(Club $club): Collection {
        $today = today();

        return $club->users()
            ->wherePivot('status', MemberStatus::ACTIVE->value)
            ->withWhereHas('mandates', fn ($query) => $query
                ->where('club_id', $club->id)
                ->active($today)
                ->with('position')
            )
            ->get()
            ->values();
    }

    public function add(Club $club, User $user): void {
        $club->users()->syncWithoutDetaching([
            $user->id => [
                'join_at' => null,
                'left_at' => null,
            ],
        ]);
    }

    public function changeStatus(Club $club, User $user, MemberStatus $status): bool {
        return (bool) $club->users()->updateExistingPivot($user->id, [
            'status' => $status->value,
        ]);
    }

    public function leave(Club $club, User $user): bool {
        return (bool) $club->users()->updateExistingPivot($user->id, [
            'left_at' => today()->toDateString(),
            'status' => MemberStatus::INACTIVE->value,
        ]);
    }

    public function delete(Club $club, User $user): bool {
        return (bool) $club->users()->detach($user->id);
    }
}
