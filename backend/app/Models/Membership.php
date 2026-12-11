<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\Pivot;

class Membership extends Pivot {

    use HasFactory;

    protected $table = 'memberships';

    public $incrementing = true;

    protected $fillable = [
        'user_id',
        'club_id',
        'join_at',
        'status',
    ];

    protected function casts(): array {
        return [
            'join_at' => 'date',
        ];
    }

    public function user(): BelongsTo {
        return $this->belongsTo(User::class);
    }

    public function club(): BelongsTo {
        return $this->belongsTo(Club::class);
    }
}
