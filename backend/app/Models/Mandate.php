<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Mandate extends Model {

    use HasFactory;

    protected $fillable = [
        'user_id',
        'club_id',
        'position_id',
        'start_at',
        'end_at',
    ];

    protected function casts(): array {
        return [
            'start_at' => 'date',
            'end_at' => 'date',
        ];
    }

    public function user(): BelongsTo {
        return $this->belongsTo(User::class);
    }

    public function club(): BelongsTo {
        return $this->belongsTo(Club::class);
    }

    public function position(): BelongsTo {
        return $this->belongsTo(Position::class);
    }
}
