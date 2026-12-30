<?php

namespace App\Services;

use App\Enums\MemberStatus;
use App\Events\MembershipApproved;
use App\Events\MembershipRejected;
use App\Events\MembershipRequested;
use App\Models\Club;
use App\Models\Mandate;
use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

class MemberService {

    public function paginate(Club $club, array $filters = [], int $perPage = 15): LengthAwarePaginator {
        $today = today();

        return $club->users()
            ->wherePivot('status', '!=', MemberStatus::PENDING->value)
            ->with(['mandates' => function ($query) use ($club, $today) {
                $query->forClub($club)
                    ->active($today)
                    ->with('position');
            }])
            ->search($filters['search'] ?? null)
            ->orderByPivot('join_at', 'desc')
            ->paginate($perPage);
    }

    public function pendingRequests(Club $club, array $filters = [], int $perPage = 15): LengthAwarePaginator {
        return $club->users()
            ->wherePivot('status', MemberStatus::PENDING->value)
            ->search($filters['search'] ?? null)
            ->orderByPivot('created_at', 'desc')
            ->paginate($perPage);
    }

    public function trombinoscopeMembers(Club $club): Collection {
        return $club->users()
            ->wherePivot('status', MemberStatus::ACTIVE->value)
            ->with('student.filiere')
            ->orderBy('last_name')
            ->orderBy('first_name')
            ->get();
    }

    public function trombinoscopeOfficeMembers(Club $club): Collection {
        $today = today();

        return $club->users()
            ->wherePivot('status', MemberStatus::ACTIVE->value)
            ->withWhereHas('mandates', fn ($query) => $query
                ->forClub($club)
                ->active($today)
                ->with('position')
            )
            ->with('student.filiere')
            ->orderBy('last_name')
            ->orderBy('first_name')
            ->get()
            ->values();
    }

    public function officeMembers(Club $club): Collection {
        $today = today();

        return $club->users()
            ->wherePivot('status', MemberStatus::ACTIVE->value)
            ->withWhereHas('mandates', fn ($query) => $query
                ->forClub($club)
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

    public function request(Club $club, User $user): void {
        $club->users()->syncWithoutDetaching([
            $user->id => [
                'join_at' => null,
                'left_at' => null,
                'status' => MemberStatus::PENDING->value,
            ],
        ]);

        MembershipRequested::dispatch($club, $user);
    }

    public function approve(Club $club, User $user): bool {
        $isPending = $club->users()
            ->where('users.id', $user->id)
            ->wherePivot('status', MemberStatus::PENDING->value)
            ->exists();

        if (! $isPending) {
            return false;
        }

        $approved = (bool) $club->users()->updateExistingPivot($user->id, [
            'status' => MemberStatus::ACTIVE->value,
            'join_at' => today()->toDateString(),
            'left_at' => null,
        ]);

        if ($approved) {
            MembershipApproved::dispatch($club, $user);
        }

        return $approved;
    }

    public function reject(Club $club, User $user): bool {
        $isPending = $club->users()
            ->where('users.id', $user->id)
            ->wherePivot('status', MemberStatus::PENDING->value)
            ->exists();

        if (! $isPending) {
            return false;
        }

        $rejected = (bool) $club->users()->detach($user->id);

        if ($rejected) {
            MembershipRejected::dispatch($club, $user);
        }

        return $rejected;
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

    public function hasUnfinishedMandates(Club $club, User $user): bool {
        return Mandate::query()
            ->forClub($club)
            ->forUser($user)
            ->notExpired(today())
            ->exists();
    }

    public function delete(Club $club, User $user): bool {
        if ($this->hasUnfinishedMandates($club, $user)) {
            return false;
        }

        return (bool) $club->users()->detach($user->id);
    }
}
