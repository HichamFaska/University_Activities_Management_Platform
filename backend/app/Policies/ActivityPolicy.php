<?php

namespace App\Policies;

use App\Enums\ActivityStatus;
use App\Models\Activity;
use App\Models\User;

class ActivityPolicy {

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
}
