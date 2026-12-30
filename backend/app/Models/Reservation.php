<?php

namespace App\Models;

use App\Enums\ReservationStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Attributes\Scope;

class Reservation extends Model
{
    use HasFactory;

    protected $fillable = [
        'salle_id',
        'user_id',
        'title',
        'description',
        'start_time',
        'end_time',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'start_time' => 'datetime',
            'end_time' => 'datetime',
            'status' => ReservationStatus::class,
        ];
    }

    public function salle(): BelongsTo
    {
        return $this->belongsTo(Salle::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    #[Scope]
    protected function ofStatus(Builder $query, ?string $status): void
    {
        if ($status === null || $status === '') {
            return;
        }

        $query->where('status', $status);
    }

    #[Scope]
    protected function forSalle(Builder $query, ?int $salleId): void
    {
        if ($salleId === null) {
            return;
        }

        $query->where('salle_id', $salleId);
    }

    #[Scope]
    protected function forUser(Builder $query, ?int $userId): void
    {
        if ($userId === null) {
            return;
        }

        $query->where('user_id', $userId);
    }
}
