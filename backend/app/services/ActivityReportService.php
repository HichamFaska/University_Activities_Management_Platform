<?php

namespace App\Services;

use App\Enums\ValidationStatus;
use App\Events\ActivityReportApproved;
use App\Events\ActivityReportRejected;
use App\Events\ActivityReportSubmitted;
use App\Models\Activity;
use App\Models\ActivityReport;
use App\Models\User;

class ActivityReportService {

    public function save(Activity $activity, User $author, string $content): ActivityReport {
        $report = ActivityReport::query()->updateOrCreate(
            ['activity_id' => $activity->id],
            [
                'user_id' => $author->id,
                'content' => $content,
                'decision' => ValidationStatus::PENDING,
                'validator_id' => null,
                'comments' => null,
                'decided_at' => null,
            ],
        )->load(['author', 'validator']);

        ActivityReportSubmitted::dispatch($report);

        return $report;
    }

    public function approve(ActivityReport $report, User $validator, string $comments): ActivityReport {
        $report->update([
            'decision' => ValidationStatus::APPROVED,
            'validator_id' => $validator->id,
            'comments' => $comments,
            'decided_at' => now(),
        ]);

        $report = $report->load(['author', 'validator']);

        ActivityReportApproved::dispatch($report);

        return $report;
    }

    public function reject(ActivityReport $report, User $validator, string $comments): ActivityReport {
        $report->update([
            'decision' => ValidationStatus::REJECTED,
            'validator_id' => $validator->id,
            'comments' => $comments,
            'decided_at' => now(),
        ]);

        $report = $report->load(['author', 'validator']);

        ActivityReportRejected::dispatch($report);

        return $report;
    }
}
