<?php

namespace App\Models;

use App\Enums\ActivityStatus;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class Activity extends Model {

    use HasFactory, SoftDeletes;

    protected $fillable = [
        'title',
        'slug',
        'description',
        'cover_path',
        'registration_starts_at',
        'registration_ends_at',
        'capacity',
        'start_at',
        'end_at',
        'status',
        'user_id',
    ];

    protected function casts(): array {
        return [
            'registration_starts_at' => 'datetime',
            'registration_ends_at' => 'datetime',
            'capacity' => 'integer',
            'start_at' => 'datetime',
            'end_at' => 'datetime',
            'status' => ActivityStatus::class,
        ];
    }

    protected static function booted(): void {
        static::creating(function (Activity $activity) {
            if (blank($activity->slug)) {
                $activity->slug = Str::slug($activity->title);
            }
        });

        static::updating(function (Activity $activity) {
            if ($activity->isDirty('title') && ! $activity->isDirty('slug')) {
                $activity->slug = Str::slug($activity->title);
            }
        });
    }

    public function getRouteKeyName(): string {
        return 'slug';
    }

    /*
    |--------------------------------------------------------------------------
    | Relationships
    |--------------------------------------------------------------------------
    */

    public function clubs(): BelongsToMany {
        return $this->belongsToMany(Club::class)
            ->withTimestamps();
    }

    public function registeredUsers(): BelongsToMany {
        return $this->belongsToMany(User::class, 'activity_user')
            ->withTimestamps();
    }

    public function user(): BelongsTo {
        return $this->belongsTo(User::class);
    }

    public function validations(): HasMany {
        return $this->hasMany(ActivityValidation::class);
    }

    public function reservations(): HasMany {
        return $this->hasMany(Reservation::class);
    }

    public function report(): HasOne {
        return $this->hasOne(ActivityReport::class);
    }

    /*
    |--------------------------------------------------------------------------
    | Helpers
    |--------------------------------------------------------------------------
    */

    public function isFinished(): bool {
        $end = $this->end_at ?? $this->start_at;

        return $end !== null && $end->isPast();
    }

    public function isRegistrationOpen(): bool {
        $now = now();

        if ($this->registration_starts_at && $now->lt($this->registration_starts_at)) {
            return false;
        }

        if ($this->registration_ends_at && $now->gt($this->registration_ends_at)) {
            return false;
        }

        return true;
    }

    /*
    |--------------------------------------------------------------------------
    | Accessors
    |--------------------------------------------------------------------------
    */

    public function getCoverUrlAttribute(): ?string {
        /** @var \Illuminate\Filesystem\FilesystemAdapter $storage */
        $storage = Storage::disk('public');

        return $this->cover_path
            ? $storage->url($this->cover_path)
            : null;
    }

    /*
    |--------------------------------------------------------------------------
    | Scopes
    |--------------------------------------------------------------------------
    */

    #[Scope]
    protected function search(Builder $query, ?string $search): void {
        $search = trim($search ?? '');

        if ($search === '') {
            return;
        }

        $query->where(function (Builder $query) use ($search) {
            $query->whereLike('title', "%{$search}%")
                ->orWhereLike('slug', "%{$search}%")
                ->orWhereLike('description', "%{$search}%");
        });
    }

    #[Scope]
    protected function ofStatus(Builder $query, ActivityStatus|string|null $status): void {
        if ($status === null || $status === '') {
            return;
        }

        $query->where('status', $status instanceof ActivityStatus ? $status->value : $status);
    }
}
