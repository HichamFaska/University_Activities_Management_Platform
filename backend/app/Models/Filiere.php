<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Builder;



class Filiere extends Model {

    use HasFactory;

    protected $fillable = [
        'code',
        'name',
        'description',
    ];

    /*
    |--------------------------------------------------------------------------
    | Relationships
    |--------------------------------------------------------------------------
    */

    public function students(): HasMany {
        return $this->hasMany(Student::class);
    }
    /*
    |--------------------------------------------------------------------------
    | Scopes
    |--------------------------------------------------------------------------
    */  
    public function scopeSearch(Builder $query, ?string $term): Builder {
    return $query->when($term, function (Builder $q) use ($term) {
        $q->where(function (Builder $q) use ($term) {
            $q->where('code', 'ilike', "%{$term}%")
                ->orWhere('name', 'ilike', "%{$term}%");
        });
    });
}
}
