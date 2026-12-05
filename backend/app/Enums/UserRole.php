<?php

namespace App\Enums;

enum UserRole: string {
    case USER = 'user';
    case ADMIN = 'admin';

    public static function default(): self {
        return self::USER;
    }
}