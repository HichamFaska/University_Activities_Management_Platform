<?php

namespace App\Models;

use App\Enums\ActivityStatus;
use App\Enums\ReservationStatus;
use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Reservation extends Model {

    use HasFactory, SoftDeletes;

    protected $fillable = [
        'salle_id',
        'activity_id',
        'requested_by',
        'decided_by',
        'motif',
        'start_at',
        'end_at',
        'status',
        'decision_comment',
        'decided_at',
    ];

    protected $attributes = [
        'status' => ReservationStatus::PENDING->value,
    ];

    protected function casts(): array {
        return [
            'start_at' => 'datetime',
            'end_at' => 'datetime',
            'decided_at' => 'datetime',
            'status' => ReservationStatus::class,
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | Relationships
    |--------------------------------------------------------------------------
    */

    public function salle(): BelongsTo {
        return $this->belongsTo(Salle::class);
    }

    public function activity(): BelongsTo {
        return $this->belongsTo(Activity::class);
    }

    public function requester(): BelongsTo {
        return $this->belongsTo(User::class, 'requested_by');
    }

    public function decider(): BelongsTo {
        return $this->belongsTo(User::class, 'decided_by');
    }

    /*
    |--------------------------------------------------------------------------
    | Helpers
    |--------------------------------------------------------------------------
    */

    public function isRequestedBy(User $user): bool {
        return $this->requested_by === $user->id;
    }

    public function isPending(): bool {
        return $this->status === ReservationStatus::PENDING;
    }

    public function isApproved(): bool {
        return $this->status === ReservationStatus::APPROVED;
    }

    public function isRejected(): bool {
        return $this->status === ReservationStatus::REJECTED;
    }

    public function isCancelled(): bool {
        return $this->status === ReservationStatus::CANCELLED;
    }

    public function hasValidatedActivity(): bool {
        return $this->activity?->status === ActivityStatus::VALIDATED;
    }

    public function overlaps(CarbonInterface $start, CarbonInterface $end): bool {
        return $this->start_at->lt($end) && $this->end_at->gt($start);
    }

    /*
    |--------------------------------------------------------------------------
    | Scopes
    |--------------------------------------------------------------------------
    */

    #[Scope]
    protected function overlapping(Builder $query, CarbonInterface $start, CarbonInterface $end): void {
        $query->where('start_at', '<', $end)
            ->where('end_at', '>', $start);
    }

    #[Scope]
    protected function active(Builder $query): void {
        $query->whereIn('status', [
            ReservationStatus::PENDING->value,
            ReservationStatus::APPROVED->value,
        ]);
    }

    #[Scope]
    protected function search(Builder $query, ?string $search): void {
        $search = trim($search ?? '');

        if ($search === '') {
            return;
        }

        $query->where(function (Builder $query) use ($search): void {
            $query->whereHas('salle', fn (Builder $query) => $query->whereLike('name', "%{$search}%"))
                ->orWhereHas('activity', fn (Builder $query) => $query->whereLike('title', "%{$search}%"))
                ->orWhereHas('requester', fn (Builder $query) => $query->whereLike('name', "%{$search}%"))
                ->orWhereLike('motif', "%{$search}%");
        });
    }

    #[Scope]
    protected function ofStatus(Builder $query, ReservationStatus|string|null $status): void {
        if ($status === null || $status === '') {
            return;
        }

        $query->where('status', $status instanceof ReservationStatus ? $status->value : $status);
    }
}
