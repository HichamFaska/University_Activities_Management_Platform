<?php

namespace App\Models;

use App\Enums\ValidationStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ActivityValidation extends Model {

    use HasFactory;

    protected $fillable = [
        'activity_id',
        'step_id',
        'validator_id',
        'decision',
        'comments',
        'decided_at',
    ];

    protected function casts(): array {
        return [
            'decision' => ValidationStatus::class,
            'decided_at' => 'datetime',
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | Relationships
    |--------------------------------------------------------------------------
    */

    public function activity(): BelongsTo {
        return $this->belongsTo(Activity::class);
    }

    public function step(): BelongsTo {
        return $this->belongsTo(ValidationStep::class, 'step_id');
    }

    public function validator(): BelongsTo {
        return $this->belongsTo(User::class, 'validator_id');
    }
}
