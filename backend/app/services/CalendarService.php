<?php

namespace App\Services;

use App\Enums\ActivityStatus;
use App\Enums\ReservationStatus;
use App\Models\Activity;
use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;

class CalendarService {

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
}
