<?php

namespace App\Models;

use App\Enums\ReclamationStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Reclamation extends Model {

    use HasFactory;

    // « statut » est volontairement absent : seul un traitement autorisé
    // (ReclamationPolicy::process) doit pouvoir le modifier.
    protected $fillable = [
        'user_id',
        'sujet',
        'message',
    ];

    protected $attributes = [
        'statut' => ReclamationStatus::EN_ATTENTE->value,
    ];

    protected function casts(): array {
        return [
            'statut' => ReclamationStatus::class,
        ];
    }

    public function user(): BelongsTo {
        return $this->belongsTo(User::class);
    }

    public function isOwnedBy(User $user): bool {
        return (int) $this->user_id === (int) $user->id;
    }

    public function isPending(): bool {
        return $this->statut === ReclamationStatus::EN_ATTENTE;
    }
}
