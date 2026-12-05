<?php

namespace App\Enums;

enum RolePermission: string {

    case USERS_VIEW = 'users.view';
    case USERS_CREATE = 'users.create';
    case USERS_BLOCK = 'users.block';
    case USERS_UNBLOCK = 'users.unblock';
    case USERS_DELETE = 'users.delete';
}