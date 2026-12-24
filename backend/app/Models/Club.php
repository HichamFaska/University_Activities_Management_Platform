<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class Club extends Model {

    use HasFactory, SoftDeletes;

    protected $fillable = [
        'name',
        'acronym',
        'slug',
        'description',
        'logo_path',
        'cover_image_path',
        'website',
        'social_links',
        'founded_at',
    ];

    protected function casts(): array {
        return [
            'social_links' => 'array',
            'founded_at' => 'date',
        ];
    }

    protected static function booted(): void {
        static::creating(function (Club $club) {
            $club->slug = Str::slug($club->name);
        });

        static::updating(function (Club $club) {
            if ($club->isDirty('name')) {
                $club->slug = Str::slug($club->name);
            }
        });
    }

    public function getRouteKeyName(): string {
        return 'slug';
    }

    /*
    |--------------------------------------------------------------------------
    | Accessors
    |--------------------------------------------------------------------------
    */

    public function getLogoUrlAttribute(): ?string {
        /** @var \Illuminate\Filesystem\FilesystemAdapter $storage */
        $storage = Storage::disk('public');

        return $this->logo_path
            ? $storage->url($this->logo_path)
            : null;
    }

    public function getCoverImageUrlAttribute(): ?string {
        /** @var \Illuminate\Filesystem\FilesystemAdapter $storage */
        $storage = Storage::disk('public');

        return $this->cover_image_path
            ? $storage->url($this->cover_image_path)
            : null;
    }

    /*
    |--------------------------------------------------------------------------
    | Relationships
    |--------------------------------------------------------------------------
    */

    public function users(): BelongsToMany {
        return $this->belongsToMany(User::class)
            ->withPivot(['join_at', 'status', 'left_at'])
            ->withTimestamps();
    }

    public function sponsorships(): BelongsToMany {
        return $this->belongsToMany(User::class, 'sponsorships')
            ->withTimestamps();
    }

    public function mandates(): HasMany {
        return $this->hasMany(Mandate::class);
    }

    public function activities(): BelongsToMany {
        return $this->belongsToMany(Activity::class)
            ->withTimestamps();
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
            $query->whereLike('name', "%{$search}%")
                ->orWhereLike('acronym', "%{$search}%")
                ->orWhereLike('slug', "%{$search}%")
                ->orWhereLike('description', "%{$search}%");
        });
    }
}
