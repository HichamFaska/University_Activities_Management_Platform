<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\Pivot;

class Mandate extends Pivot {

    use HasFactory;

    protected $table = 'mandates';

    protected $fillable = [
        'membership_id',
        'position_id',
        'start_at',
        'end_at',
    ];

    protected function casts(): array {
        return [
            'start_at' => 'datetime',
            'end_at' => 'date',
        ];
    }

    public function membership(): BelongsTo {
        return $this->belongsTo(Membership::class);
    }

    public function position(): BelongsTo {
        return $this->belongsTo(Position::class);
    }
}
