<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Position extends Model {

    use HasFactory;

    protected $fillable = [
        'name',
        'description',
    ];

    public function memberships(): BelongsToMany {
        return $this->belongsToMany(
            Membership::class,
            'mandates',
            'position_id',
            'membership_id'
        )
            ->using(Mandate::class)
            ->withPivot(['start_at', 'end_at'])
            ->withTimestamps();
    }

    public function permissions(): BelongsToMany {
        return $this->belongsToMany(Permission::class)
            ->withTimestamps();
    }
}
