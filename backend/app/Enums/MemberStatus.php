<?php

namespace App\Enums;

enum MemberStatus: string {

    case ACTIVE = 'active';
    case INACTIVE = 'inactive';
    case PENDING = 'pending';
    case SUSPENDED = 'suspended';

    public static function default(): self {
        return self::PENDING;
    }

    public function color(): string {
        return match ($this) {
            self::ACTIVE => 'green',
            self::PENDING => 'amber',
            self::INACTIVE => 'zinc',
            self::SUSPENDED => 'red',
        };
    }

    public function icon(): string {
        return match ($this) {
            self::ACTIVE => 'check-circle',
            self::PENDING => 'clock',
            self::INACTIVE => 'minus-circle',
            self::SUSPENDED => 'x-circle',
        };
    }
}
