<?php

namespace App\Enums;

enum ActivityStatus: string {

    case DRAFT = 'draft';
    case PENDING = 'pending';
    case VALIDATED = 'validated';
    case REJECTED = 'rejected';
    case ARCHIVED = 'archived';

    public static function default(): self {
        return self::DRAFT;
    }

    public function canBeSubmitted(): bool {
        return in_array($this, [self::DRAFT, self::REJECTED], true);
    }

    public function canBeArchived(): bool {
        return $this === self::VALIDATED;
    }

    public function label(): string {
        return match ($this) {
            self::DRAFT => 'Brouillon',
            self::PENDING => 'En attente de validation',
            self::VALIDATED => 'Validée',
            self::REJECTED => 'Rejetée',
            self::ARCHIVED => 'Archivée',
        };
    }

    public function color(): string {
        return match ($this) {
            self::DRAFT => 'zinc',
            self::PENDING => 'amber',
            self::VALIDATED => 'green',
            self::REJECTED => 'red',
            self::ARCHIVED => 'zinc',
        };
    }

    public function icon(): string {
        return match ($this) {
            self::DRAFT => 'pencil',
            self::PENDING => 'clock',
            self::VALIDATED => 'check-circle',
            self::REJECTED => 'x-circle',
            self::ARCHIVED => 'archive-box',
        };
    }
}
