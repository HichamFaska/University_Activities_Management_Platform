<?php

namespace App\Enums;

enum RolePermission: string {

    // Users management
    case USERS_VIEW = 'users.view';
    case USERS_CREATE = 'users.create';
    case USERS_BLOCK = 'users.block';
    case USERS_UNBLOCK = 'users.unblock';
    case USERS_DELETE = 'users.delete';
    case USERS_UPDATE = 'users.update';
    case USERS_ASSIGN_ROLES = 'users.assign_roles';

    // Roles and permissions management
    case ROLES_VIEW = 'roles.view';
    case ROLES_CREATE = 'roles.create';
    case ROLES_UPDATE = 'roles.update';
    case ROLES_DELETE = 'roles.delete';
    case ROLES_ASSIGN_PERMISSIONS = 'roles.assign_permissions';

    // Clubs management
    case CLUBS_VIEW = 'clubs.view';
    case CLUBS_CREATE = 'clubs.create';
    case CLUBS_UPDATE = 'clubs.update';
    case CLUBS_DELETE = 'clubs.delete';

    // Members management
    case MEMBERS_VIEW = 'members.view';
    case MEMBERS_CREATE = 'members.create';
    case MEMBERS_UPDATE = 'members.update';
    case MEMBERS_DELETE = 'members.delete';

    // Activities management
    case ACTIVITIES_VIEW = 'activities.view';
    case ACTIVITIES_CREATE = 'activities.create';
    case ACTIVITIES_UPDATE = 'activities.update';
    case ACTIVITIES_SUBMIT = 'activities.submit';
    case ACTIVITIES_VALIDATE = 'activities.validate';
    case ACTIVITIES_REJECT = 'activities.reject';
    case ACTIVITIES_TRACK = 'activities.track';
    case ACTIVITIES_REPORT = 'activities.report';
    case ACTIVITIES_ARCHIVE = 'activities.archive';

    // Reservations management
    case RESERVATIONS_VIEW = 'reservations.view';
    case RESERVATIONS_CREATE = 'reservations.create';
    case RESERVATIONS_UPDATE = 'reservations.update';
    case RESERVATIONS_CANCEL = 'reservations.cancel';
    case RESERVATIONS_PROCESS = 'reservations.process';
}