<?php

namespace App\Models;

use App\Enums\ValidationStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ActivityReport extends Model {

    use HasFactory;

    protected $fillable = [
        'activity_id',
        'user_id',
        'content',
        'decision',
        'validator_id',
        'comments',
        'decided_at',
    ];

    protected function casts(): array {
        return [
            'decision' => ValidationStatus::class,
            'decided_at' => 'datetime',
        ];
    }

    public function activity(): BelongsTo {
        return $this->belongsTo(Activity::class);
    }

    public function author(): BelongsTo {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function validator(): BelongsTo {
        return $this->belongsTo(User::class, 'validator_id');
    }

    public function isPending(): bool {
        return $this->decision === ValidationStatus::PENDING;
    }

    public function isApproved(): bool {
        return $this->decision === ValidationStatus::APPROVED;
    }
}
