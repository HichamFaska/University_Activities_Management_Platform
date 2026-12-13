<?php

namespace App\Enums;

enum MembershipStatus: string {
    
    case ACTIVE = 'active';
    case INACTIVE = 'inactive';
    case PENDING = 'pending';
    case SUSPENDED = 'suspended';

    public static function default(): self {
        return self::PENDING;
    }
}
