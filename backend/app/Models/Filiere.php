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
    public function scopeSearch(Builder $query, ?string $search): Builder {
    return $query->when($search, function (Builder $query) use ($search) {
        $query->where(function (Builder $query) use ($search) {
            $query->where('code', 'ilike', "%{$search}%")
                ->orWhere('name', 'ilike', "%{$search}%");
        });
    });
}
}

