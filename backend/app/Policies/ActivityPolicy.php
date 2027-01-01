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

    public function viewValidation(User $user): bool {
        return $user->can('activities.validate') || $user->can('activities.reject');
    }

    public function viewValidationHistory(User $user, Activity $activity): bool {
        if ($user->id === $activity->user_id) {
            return true;
        }

        if ($user->can('activities.view_validation_history')) {
            return true;
        }

        return false;
    }

    public function view(User $user, Activity $activity): bool {
        if ($user->id === $activity->user_id) {
            return true;
        }

        if ($activity->status === ActivityStatus::VALIDATED) {
            return $user->can('activities.view');
        }

        if ($activity->status === ActivityStatus::PENDING) {
            return $user->can('activities.view') || $user->can('activities.validate');
        }

        if ($activity->status === ActivityStatus::REJECTED) {
            return $user->can('activities.validate');
        }

        if ($activity->status === ActivityStatus::ARCHIVED) {
            return $user->can('activities.archive');
        }

        return false;
    }

    public function viewArchived(User $user): bool {
        return $user->can('activities.archive');
    }

    public function create(User $user): bool {
        return $user->can('activities.create');
    }

    public function update(User $user, Activity $activity): bool {
        if ($user->id === $activity->user_id && $user->can('activities.update')) {
            return true;
        }

        return false;
    }

    public function delete(User $user, Activity $activity): bool {
        if ($user->id === $activity->user_id && $user->can('activities.delete')) {
            return true;
        }

        return false;
    }

    public function submit(User $user, Activity $activity): bool {
        if ($activity->status !== ActivityStatus::DRAFT) {
            return false;
        }

        if ($user->id === $activity->user_id && $user->can('activities.submit')) {
            return true;
        }

        return false;
    }

    public function resubmit(User $user, Activity $activity): bool {
        if ($activity->status !== ActivityStatus::REJECTED) {
            return false;
        }

        if ($user->id === $activity->user_id && $user->can('activities.submit')) {
            return true;
        }

        return false;
    }

    public function approve(User $user, Activity $activity): bool {
        return $activity->status === ActivityStatus::PENDING
            && $user->can('activities.validate');
    }

    public function reject(User $user, Activity $activity): bool {
        return $activity->status === ActivityStatus::PENDING
            && $user->can('activities.reject');
    }

    public function archive(User $user, Activity $activity): bool {
        if ($activity->status !== ActivityStatus::VALIDATED) {
            return false;
        }

        if (! $activity->isFinished()) {
            return false;
        }

        if (! $activity->report?->isApproved()) {
            return false;
        }

        if ($user->can('activities.archive')) {
            return true;
        }

        return false;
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
