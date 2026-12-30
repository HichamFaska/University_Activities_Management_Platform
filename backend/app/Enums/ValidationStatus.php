<?php

namespace App\Enums;

enum ValidationStatus: string {
    case PENDING = 'pending';
    case APPROVED = 'approved';
    case REJECTED = 'rejected';

    public static function default(): self {
        return self::PENDING;
    }

    public function label(): string {
        return match ($this) {
            self::PENDING => 'En attente',
            self::APPROVED => 'Approuvée',
            self::REJECTED => 'Refusée',
        };
    }

    public function color(): string {
        return match ($this) {
            self::PENDING => 'amber',
            self::APPROVED => 'green',
            self::REJECTED => 'red',
        };
    }

    public function icon(): string {
        return match ($this) {
            self::PENDING => 'clock',
            self::APPROVED => 'check-circle',
            self::REJECTED => 'x-circle',
        };
    }
}
