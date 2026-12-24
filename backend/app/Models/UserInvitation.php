<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UserInvitation extends Model {

    use HasFactory;

    protected $fillable = [
        'user_id',
        'token',
        'expires_at',
        'used_at',
    ];

    protected $hidden = [
        'token',
    ];

    protected function casts(): array {
        return [
            'expires_at' => 'datetime',
            'used_at' => 'datetime',
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | Relationships
    |--------------------------------------------------------------------------
    */

    public function user(): BelongsTo {
        return $this->belongsTo(User::class);
    }

    /*
    |--------------------------------------------------------------------------
    | Helpers
    |--------------------------------------------------------------------------
    */

    public function isUsed(): bool {
        return $this->used_at !== null;
    }

    public function isExpired(): bool {
        return $this->expires_at->isPast();
    }

    public function isValid(): bool {
        return ! $this->isUsed() && ! $this->isExpired();
    }
}
