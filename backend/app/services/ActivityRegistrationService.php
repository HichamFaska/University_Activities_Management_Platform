<?php

namespace App\Services;

use App\Models\Activity;
use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;

class ActivityRegistrationService {

    public function register(Activity $activity, User $user): bool {
        return DB::transaction(function () use ($activity, $user) {

            $activity = Activity::lockForUpdate()->find($activity->id);

            if (! $activity->isRegistrationOpen()) {
                return false;
            }

            if ($this->isRegistered($activity, $user)) {
                return false;
            }

            if ($activity->capacity !== null) {
                $currentCount = $activity->registeredUsers()->count();
                if ($currentCount >= $activity->capacity) {
                    return false;
                }
            }

            $activity->registeredUsers()->attach($user->id);

            return true;
        });
    }

    public function unregister(Activity $activity, User $user): bool {
        if (! $this->isRegistered($activity, $user)) {
            return false;
        }

        return (bool) $activity->registeredUsers()->detach($user->id);
    }

    public function isRegistered(Activity $activity, User $user): bool {
        return $activity->registeredUsers()->where('user_id', $user->id)->exists();
    }

    public function getParticipants(Activity $activity, array $filters = [], int $perPage = 15): LengthAwarePaginator {
        return $activity->registeredUsers()
            ->with(['student.filiere'])
            ->search($filters['search'] ?? null)
            ->latest('activity_user.created_at')
            ->paginate($perPage);
    }
}
