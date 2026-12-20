<?php

namespace App\Enums;

enum ValidationStatus: string {
    case PENDING = 'pending';
    case APPROVED = 'approved';
    case REJECTED = 'rejected';

    public static function default(): self {
        return self::PENDING;
    }
}
