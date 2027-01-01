<?php

namespace App\Services;

use App\Enums\ActivityStatus;
use App\Enums\MemberStatus;
use App\Models\Activity;
use App\Models\Club;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;

class DashboardService {

    /**
     * Statuses counted on the public dashboard.
     */
    private const PUBLIC_STATUSES = [
        ActivityStatus::VALIDATED,
        ActivityStatus::ARCHIVED,
    ];

    public function totalUsers(): int {
        return User::count();
    }

    public function totalClubs(): int {
        return Club::count();
    }

    public function activitiesThisYear(): int {
        return $this->thisYear()->count();
    }

    public function topEvents(int $limit = 5): Collection {
        return $this->thisYear()
            ->with('clubs')
            ->withCount('registeredUsers')
            ->orderByDesc('registered_users_count')
            ->orderBy('start_at')
            ->limit($limit)
            ->get();
    }

    

    public function upcomingEvents(int $limit = 5): Collection {
        return Activity::query()
            ->with('clubs')
            ->withCount('registeredUsers')
            ->where('status', ActivityStatus::VALIDATED->value)
            ->where('start_at', '>', now())
            ->orderBy('start_at')
            ->limit($limit)
            ->get();
    }

    public function topClubs(int $limit = 3): Collection {
        return Club::query()
            ->withCount(['activities as activities_count' => function (Builder $query) {
                $query->whereIn('status', $this->publicStatusValues())
                    ->whereBetween('start_at', $this->yearRange());
            }])
            ->withCount(['users as active_members_count' => function (Builder $query) {
                $query->where('club_user.status', MemberStatus::ACTIVE->value);
            }])
            ->orderByDesc('activities_count')
            ->orderBy('name')
            ->limit($limit)
            ->get()
            ->filter(fn (Club $club) => $club->activities_count > 0)
            ->values();
    }

    private function published(): Builder {
        return Activity::query()->whereIn('status', $this->publicStatusValues());
    }

    private function thisYear(): Builder {
        return $this->published()->whereBetween('start_at', $this->yearRange());
    }

    private function yearRange(): array {
        return [now()->startOfYear(), now()->endOfYear()];
    }

    private function publicStatusValues(): array {
        return array_map(fn (ActivityStatus $status) => $status->value, self::PUBLIC_STATUSES);
    }
}