<?php

namespace App\Models;

use App\Enums\MemberStatus;
use App\Enums\UserRole;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Storage;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Support\Str;

class User extends Authenticatable implements MustVerifyEmail {

    use HasFactory, Notifiable, SoftDeletes;

    protected $fillable = [
        'uuid',
        'first_name',
        'last_name',
        'email',
        'email_verified_at',
        'password',
        'is_active',
        'phone',
        'avatar',
        'role_id',
        'is_student',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array {
        return [
            'email_verified_at' => 'datetime',
            'is_active' => 'boolean',
            'is_student' => 'boolean',
            'password' => 'hashed',
        ];
    }

    public function getRouteKeyName(): string {
        return 'uuid';
    }

    protected static function booted(): void {
        static::creating(function (User $user){
            $user->uuid = Str::uuid();
        });
    }

    /*
    |--------------------------------------------------------------------------
    | Relationships
    |--------------------------------------------------------------------------
    */

    public function role(): BelongsTo {
        return $this->belongsTo(Role::class);
    }

    public function clubs(): BelongsToMany {
        return $this->belongsToMany(Club::class)
            ->withPivot(['join_at', 'status', 'left_at'])
            ->withTimestamps();
    }

    public function club(): HasOne {
        return $this->hasOne(Club::class, 'parrain_id');
    }

    public function mandates(): HasMany {
        return $this->hasMany(Mandate::class);
    }

    public function activities(): HasMany {
        return $this->hasMany(Activity::class);
    }

    public function registeredActivities(): BelongsToMany {
        return $this->belongsToMany(Activity::class, 'activity_user')
            ->withTimestamps();
    }

    public function validations(): HasMany {
        return $this->hasMany(ActivityValidation::class, 'validator_id');
    }

    public function student(): HasOne {
        return $this->hasOne(Student::class);
    }

    public function invitations(): HasMany {
        return $this->hasMany(UserInvitation::class);
    }

    public function reservations(): HasMany {
        return $this->hasMany(Reservation::class, 'requested_by');
    }

    public function decidedReservations(): HasMany {
        return $this->hasMany(Reservation::class, 'decided_by');
    }


    /*
    |--------------------------------------------------------------------------
    | Helpers
    |--------------------------------------------------------------------------
    */

    public function isActive(): bool {
        return (bool) $this->is_active;
    }

    public function isStudent(): bool {
        return (bool) $this->is_student;
    }

    public function hasMembershipStatusIn(Club $club, array $statuses): bool {
        return $this->clubs()
            ->where('clubs.id', $club->id)
            ->wherePivotIn('status', $statuses)
            ->exists();
    }

    public function canParticipateIn(Activity $activity): bool {
        $clubIds = $activity->clubs()->pluck('clubs.id');

        $hasActiveMandate = $this->mandates()
            ->active(now())
            ->whereIn('club_id', $clubIds)
            ->exists();

        if ($hasActiveMandate) {
            return false;
        }

        return $this->clubs()
            ->whereIn('clubs.id', $clubIds)
            ->where('club_user.status', MemberStatus::ACTIVE)
            ->exists();
    }

    /*
    |--------------------------------------------------------------------------
    | Accessors
    |--------------------------------------------------------------------------
    */

    public function getFullNameAttribute(): string {
        return "{$this->first_name} {$this->last_name}";
    }

    public function getAvatarUrlAttribute(): ?string {
        /** @var \Illuminate\Filesystem\FilesystemAdapter $storage */

        $storage = Storage::disk('public');

        return $this->avatar 
            ? $storage->url($this->avatar)
            : null;
    }

    /*
    |--------------------------------------------------------------------------
    | Mutators
    |--------------------------------------------------------------------------
    */

    protected function phone(): Attribute {
        return Attribute::make(
            set: fn (?string $value): ?string => filled($value) ? $value : null,
        );
    }
    
    
    /*
    |--------------------------------------------------------------------------
    | Scopes
    |--------------------------------------------------------------------------
    */

    #[Scope]
    protected function search(Builder $query, ?string $term): void {
        $term = trim($term ?? '');

        if ($term === '') {
            return;
        }

        $query->where(function (Builder $query) use ($term) {
            $query->whereLike('first_name', "%{$term}%")
                ->orWhereLike('last_name', "%{$term}%")
                ->orWhereLike('email', "%{$term}%")
                ->orWhereLike('phone', "%{$term}%");
        });
    }

    #[Scope]
    protected function filterByRole(Builder $query, ?int $roleId): void {
        if ($roleId !== null) {
            $query->where('role_id', $roleId);
        }
    }

    #[Scope]
    protected function filterByStatus(Builder $query, ?bool $isActive): void {
        if ($isActive !== null) {
            $query->where('is_active', $isActive);
        }
    }

    #[Scope]
    protected function filterByVerification(Builder $query, ?bool $isVerified): void {
        if ($isVerified !== null) {
            $isVerified
                ? $query->whereNotNull('email_verified_at')
                : $query->whereNull('email_verified_at');
        }
    }

    #[Scope]
    protected function activeMemberOf(Builder $query, Club $club): void {
        $query->whereHas('clubs', function (Builder $query) use ($club) {
            $query->where('clubs.id', $club->getKey())
                ->where('club_user.status', MemberStatus::ACTIVE->value);
        });
    }

    #[Scope]
    protected function availableParrain(Builder $query, ?int $ignoreClubId = null): void {
        $query->where('is_active', true)
            ->whereHas('role', fn (Builder $query) => $query->where('name', UserRole::SPONSOR->value))
            ->whereDoesntHave('club', function (Builder $query) use ($ignoreClubId) {
                if ($ignoreClubId !== null) {
                    $query->whereKeyNot($ignoreClubId);
                }
            });
    }
}


