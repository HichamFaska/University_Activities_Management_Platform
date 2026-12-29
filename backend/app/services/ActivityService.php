<?php

namespace App\Services;

use App\Enums\ActivityStatus;
use App\Models\Activity;
use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class ActivityService {

    public function paginate(array $filters = [], int $perPage = 10): LengthAwarePaginator {
        return Activity::query()
            ->with(['user', 'clubs'])
            ->search($filters['search'] ?? null)
            ->where('status', ActivityStatus::VALIDATED)
            ->latest()
            ->paginate($perPage);
    }

    public function paginateMine(User $user, array $filters = [], int $perPage = 10): LengthAwarePaginator {
        return Activity::query()
            ->with(['user', 'clubs'])
            ->where('user_id', $user->id)
            ->search($filters['search'] ?? null)
            ->ofStatus($filters['status'] ?? null)
            ->latest()
            ->paginate($perPage);
    }

    public function paginateArchived(array $filters = [], int $perPage = 10): LengthAwarePaginator {
        return Activity::query()
            ->with(['user', 'clubs'])
            ->search($filters['search'] ?? null)
            ->where('status', ActivityStatus::ARCHIVED)
            ->latest()
            ->paginate($perPage);
    }

    public function create(array $data, array $clubIds = []): Activity {
        $activity = Activity::create($data);

        $activity->clubs()->sync($clubIds);

        return $activity->load(['user', 'clubs']);
    }

    public function update(Activity $activity, array $data, ?array $clubIds = null): Activity {
        $activity->update($data);

        if ($clubIds !== null) {
            $activity->clubs()->sync($clubIds);
        }

        return $activity->load(['user', 'clubs']);
    }

    public function delete(Activity $activity): bool {
        return (bool) $activity->delete();
    }

    public function changeStatus(Activity $activity, ActivityStatus $status): Activity {
        $activity->update(['status' => $status]);

        return $activity;
    }

    public function submit(Activity $activity): Activity {
        return $this->changeStatus($activity, ActivityStatus::PENDING);
    }

    public function resubmit(Activity $activity): Activity {
        return $this->changeStatus($activity, ActivityStatus::PENDING);
    }

    public function validate(Activity $activity): Activity {
        return $this->changeStatus($activity, ActivityStatus::VALIDATED);
    }

    public function reject(Activity $activity): Activity {
        return $this->changeStatus($activity, ActivityStatus::REJECTED);
    }

    public function archive(Activity $activity): Activity {
        return $this->changeStatus($activity, ActivityStatus::ARCHIVED);
    }
}
