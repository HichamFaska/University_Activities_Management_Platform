<?php

namespace App\Policies;

use App\Enums\ActivityStatus;
use App\Models\Activity;
use App\Models\ActivityReport;
use App\Models\User;

class ActivityReportPolicy {

    public function create(User $user, Activity $activity): bool {
        return $user->id === $activity->user_id
            && $this->activityAllowsReport($activity);
    }

    public function update(User $user, ActivityReport $report): bool {
        return $user->id === $report->activity->user_id
            && ! $report->isApproved()
            && $this->activityAllowsReport($report->activity);
    }

    private function activityAllowsReport(Activity $activity): bool {
        return $activity->status === ActivityStatus::VALIDATED
            && $activity->isFinished();
    }

    public function approve(User $user, ActivityReport $report): bool {
        return $report->isPending()
            && $user->can('activities.validate');
    }

    public function reject(User $user, ActivityReport $report): bool {
        return $report->isPending()
            && $user->can('activities.reject');
    }
}
