<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ValidationStep extends Model {

    use HasFactory;

    protected $fillable = [
        'name',
        'role_id',
        'order',
        'is_active',
    ];

    protected function casts(): array {
        return [
            'order' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | Relationships
    |--------------------------------------------------------------------------
    */

    public function role(): BelongsTo {
        return $this->belongsTo(Role::class);
    }

    public function validations(): HasMany {
        return $this->hasMany(ActivityValidation::class, 'step_id');
    }
}
