<?php

namespace App\Models;

use App\Enums\SalleType;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Salle extends Model {

    use HasFactory, SoftDeletes;

    protected $fillable = [
        'name',
        'code',
        'type',
        'capacity',
        'location',
        'description',
        'is_available',
    ];

    protected $attributes = [
        'type' => SalleType::SALLE_COURS->value,
        'is_available' => true,
    ];

    protected function casts(): array {
        return [
            'type' => SalleType::class,
            'capacity' => 'integer',
            'is_available' => 'boolean',
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | Helpers
    |--------------------------------------------------------------------------
    */

    public function isAvailable(): bool {
        return (bool) $this->is_available;
    }

    /*
    |--------------------------------------------------------------------------
    | Mutators
    |--------------------------------------------------------------------------
    */

    protected function capacity(): Attribute {
        return Attribute::make(
            set: fn ($value): ?int => filled($value) ? (int) $value : null,
        );
    }

    protected function code(): Attribute {
        return $this->nullableTrimmedAttribute();
    }

    protected function location(): Attribute {
        return $this->nullableTrimmedAttribute();
    }

    protected function description(): Attribute {
        return $this->nullableTrimmedAttribute();
    }

    private function nullableTrimmedAttribute(): Attribute {
        return Attribute::make(
            set: fn (?string $value): ?string => filled($value) ? trim($value) : null,
        );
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
                ->orWhereLike('code', "%{$search}%")
                ->orWhereLike('location', "%{$search}%")
                ->orWhereLike('description', "%{$search}%");
        });
    }

    #[Scope]
    protected function ofType(Builder $query, ?string $type): void {
        if ($type === null || $type === '') {
            return;
        }

        $query->where('type', $type);
    }

    #[Scope]
    protected function filterByAvailability(Builder $query, ?bool $isAvailable): void {
        if ($isAvailable === null) {
            return;
        }

        $query->where('is_available', $isAvailable);
    }

    /*
    |--------------------------------------------------------------------------
    | Relationships
    |--------------------------------------------------------------------------
    */

    public function reservations(): HasMany {
        return $this->hasMany(Reservation::class);
    }
}
