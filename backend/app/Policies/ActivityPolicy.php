<?php

namespace App\Policies;

use App\Enums\ActivityStatus;
use App\Models\Activity;
use App\Models\User;
use App\Services\Authorization\PermissionService;

class ActivityPolicy {

    public function __construct(
        private readonly PermissionService $permissionService
    ) {}

    public function viewAny(User $user): bool {
        return $user->can('activities.view');
    }

    public function view(User $user, Activity $activity): bool {
        if ($user->id === $activity->user_id) {
            return true;
        }

        return $user->can('activities.view');
    }

    public function create(User $user): bool {
        return $user->can('activities.create');
    }

    public function update(User $user, Activity $activity): bool {
        if ($user->id === $activity->user_id) {
            return true;
        }

        return $user->can('activities.update');
    }

    public function delete(User $user, Activity $activity): bool {
        if ($user->id === $activity->user_id) {
            return true;
        }

        return $user->can('activities.delete');
    }

    public function submit(User $user, Activity $activity): bool {
        if ($activity->status !== ActivityStatus::DRAFT) {
            return false;
        }

        if ($user->id === $activity->user_id) {
            return true;
        }

        return $user->can('activities.submit');
    }

    public function resubmit(User $user, Activity $activity): bool {
        if ($activity->status !== ActivityStatus::REJECTED) {
            return false;
        }

        if ($user->id === $activity->user_id) {
            return true;
        }

        return $user->can('activities.submit');
    }

    public function archive(User $user, Activity $activity): bool {
        if ($activity->status !== ActivityStatus::VALIDATED) {
            return false;
        }

        if ($user->id === $activity->user_id) {
            return true;
        }

        return $user->can('activities.archive');
    }

    public function participate(User $user, Activity $activity): bool {
        if ($user->id === $activity->user_id) {
            return false;
        }

        if (! $user->can('activities.participate')) {
            return false;
        }

        if ($activity->status !== ActivityStatus::VALIDATED) {
            return false;
        }

        if (! $activity->isRegistrationOpen()) {
            return false;
        }

        return $user->canParticipateIn($activity);
    }

    public function viewParticipants(User $user, Activity $activity): bool {
        if ($user->id === $activity->user_id) {
            return true;
        }

        foreach ($activity->clubs as $club) {
            if ($this->permissionService->hasPermission($user, 'activities.view_participants', $club)) {
                return true;
            }
        }

        return false;
    }
}
