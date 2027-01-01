<?php

namespace App\Services;

use App\Enums\ActivityStatus;
use App\Enums\ReservationStatus;
use App\Enums\ValidationStatus;
use App\Events\ActivityApproved;
use App\Events\ActivityRejected;
use App\Events\ActivitySubmitted;
use App\Events\ReservationRequested;
use App\Models\Activity;
use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;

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
        public function forCalendar(CarbonInterface $from, CarbonInterface $to, bool $includePending = false): Collection {
        $statuses = [ActivityStatus::VALIDATED->value];

        if ($includePending) {
            $statuses[] = ActivityStatus::PENDING->value;
        }

        return Activity::query()
            ->with([
                'clubs',
                'reservations' => fn ($query) => $query
                    ->where('status', ReservationStatus::APPROVED->value)
                    ->with('salle'),
            ])
            ->whereIn('status', $statuses)
            ->where('start_at', '<=', $to)
            ->where(function (Builder $query) use ($from) {
                $query->where('end_at', '>=', $from)
                    ->orWhere(function (Builder $query) use ($from) {
                        $query->whereNull('end_at')
                            ->where('start_at', '>=', $from);
                    });
            })
            ->orderBy('start_at')
            ->get();
    }

    public function paginateAwaitingValidation(int $perPage = 10): LengthAwarePaginator {
        return Activity::query()
            ->with(['user', 'clubs'])
            ->where('status', ActivityStatus::PENDING)
            ->latest('updated_at')
            ->paginate($perPage);
    }

    public function create(array $data, array $clubIds = []): Activity {
        $activity = Activity::create($data);

        $activity->clubs()->sync($clubIds);

        return $activity->load(['user', 'clubs']);
    }

    public function update(Activity $activity, array $data, ?array $clubIds = null): Activity {
        $data['status'] = ActivityStatus::DRAFT;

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
        $activity = $this->changeStatus($activity, ActivityStatus::PENDING);

        ActivitySubmitted::dispatch($activity);

        return $activity;
    }

    public function resubmit(Activity $activity): Activity {
        $activity = $this->changeStatus($activity, ActivityStatus::PENDING);

        ActivitySubmitted::dispatch($activity);

        return $activity;
    }

    public function approve(Activity $activity, User $validator, string $comments): Activity {
        $activity = DB::transaction(function () use ($activity, $validator, $comments) {

            $activity->update(['status' => ActivityStatus::VALIDATED]);

            $activity->validations()->create([
                'validator_id' => $validator->id,
                'decision' => ValidationStatus::APPROVED,
                'comments' => $comments,
                'decided_at' => now(),
            ]);

            return $activity->load(['user', 'clubs', 'validations.validator']);
        });

        ActivityApproved::dispatch($activity);

        $activity->reservations()
            ->where('status', ReservationStatus::PENDING)
            ->get()
            ->each(fn ($reservation) => ReservationRequested::dispatch($reservation));

        return $activity;
    }

    public function reject(Activity $activity, User $validator, string $comments): Activity {

        $activity = DB::transaction(function () use ($activity, $validator, $comments) {

            $activity->update(['status' => ActivityStatus::REJECTED]);

            $activity->validations()->create([
                'validator_id' => $validator->id,
                'decision' => ValidationStatus::REJECTED,
                'comments' => $comments,
                'decided_at' => now(),
            ]);

            $activity->reservations()
                ->where('status', ReservationStatus::PENDING)
                ->update([
                    'status' => ReservationStatus::CANCELLED,
                    'decided_by' => $validator->id,
                    'decision_comment' => $comments,
                    'decided_at' => now(),
                ]);

            return $activity->load(['user', 'clubs', 'validations.validator']);
        });

        ActivityRejected::dispatch($activity);

        return $activity;
    }

    public function archive(Activity $activity): Activity {
        return $this->changeStatus($activity, ActivityStatus::ARCHIVED);
    }
}
