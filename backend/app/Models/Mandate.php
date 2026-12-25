<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

class Mandate extends Model {

    use HasFactory;

    protected $fillable = [
        'user_id',
        'club_id',
        'position_id',
        'start_at',
        'end_at',
    ];

    protected function casts(): array {
        return [
            'start_at' => 'date',
            'end_at' => 'date',
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | Relationships
    |--------------------------------------------------------------------------
    */

    public function user(): BelongsTo {
        return $this->belongsTo(User::class)
            ->withTrashed();
    }

    public function club(): BelongsTo {
        return $this->belongsTo(Club::class);
    }

    public function position(): BelongsTo {
        return $this->belongsTo(Position::class);
    }

    /*
    |--------------------------------------------------------------------------
    | Scopes
    |--------------------------------------------------------------------------
    */

    public function scopeActive(Builder $query, Carbon $date): Builder {
        return $query
            ->whereDate('start_at', '<=', $date->toDateString())
            ->where(function (Builder $query) use ($date) {
                $query->whereNull('end_at')
                    ->orWhereDate('end_at', '>=', $date->toDateString());
            });
    }

    public function scopeExpired(Builder $query, Carbon $date): Builder {
        return $query->whereDate('end_at', '<', $date->toDateString());
    }

    public function scopeNotExpired(Builder $query, Carbon $date): Builder {
        return $query->where(function (Builder $query) use ($date) {
            $query->whereNull('end_at')
                ->orWhereDate('end_at', '>=', $date->toDateString());
        });
    }

    public function scopeSearch(Builder $query, ?string $search = null): Builder {
        $search = trim($search ?? '');

        if ($search === '') {
            return $query;
        }

        return $query->where(function (Builder $query) use ($search) {
            $query->whereHas('user', fn (Builder $query) => $query->search($search))
                ->orWhereHas('position', fn (Builder $query) => $query->whereLike('name', "%{$search}%"));
        });
    }

    public function scopeStartedInYear(Builder $query, int|string|null $year): Builder {
        if ($year === null || $year === '') {
            return $query;
        }

        return $query->whereYear('start_at', (int) $year);
    }

    public function scopeForClub(Builder $query, Club $club): Builder {
        return $query->where('club_id', $club->id);
    }

    public function scopeForUser(Builder $query, User $user): Builder {
        return $query->where('user_id', $user->id);
    }

    public function scopeForPosition(Builder $query, Position $position): Builder {
        return $query->where('position_id', $position->id);
    }
}
