<?php

namespace App\Enums;

enum RolePermission: string {

    // Users management
    case USERS_VIEW = 'users.view';
    case USERS_VIEW_ALL = 'users.view_all';
    case USERS_CREATE = 'users.create';
    case USERS_BLOCK = 'users.block';
    case USERS_UNBLOCK = 'users.unblock';
    case USERS_DELETE = 'users.delete';
    case USERS_UPDATE = 'users.update';
    case USERS_ASSIGN_ROLES = 'users.assign_roles';

    // Invitations management
    case INVITATIONS_CREATE = 'invitations.create';

    // Roles and permissions management
    case ROLES_VIEW = 'roles.view';
    case ROLES_CREATE = 'roles.create';
    case ROLES_UPDATE = 'roles.update';
    case ROLES_DELETE = 'roles.delete';
    case ROLES_ASSIGN_PERMISSIONS = 'roles.assign_permissions';

    // Positions management
    case POSITIONS_VIEW = 'positions.view';
    case POSITIONS_CREATE = 'positions.create';
    case POSITIONS_UPDATE = 'positions.update';
    case POSITIONS_DELETE = 'positions.delete';
    case POSITIONS_ASSIGN_PERMISSIONS = 'positions.assign_permissions';

    // Filieres management
    case FILIERES_VIEW = 'filieres.view';
    case FILIERES_CREATE = 'filieres.create';
    case FILIERES_UPDATE = 'filieres.update';
    case FILIERES_DELETE = 'filieres.delete';

    // Salles management
    case SALLES_VIEW = 'salles.view';
    case SALLES_CREATE = 'salles.create';
    case SALLES_UPDATE = 'salles.update';
    case SALLES_DELETE = 'salles.delete';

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

    // Memberships management
    case MEMBERSHIPS_VIEW = 'memberships.view';
    case MEMBERSHIPS_REQUEST = 'memberships.request';

    // Activities management
    case ACTIVITIES_VIEW = 'activities.view';
    case ACTIVITIES_CREATE = 'activities.create';
    case ACTIVITIES_UPDATE = 'activities.update';
    case ACTIVITIES_DELETE = 'activities.delete';
    case ACTIVITIES_SUBMIT = 'activities.submit';
    case ACTIVITIES_VALIDATE = 'activities.validate';
    case ACTIVITIES_REJECT = 'activities.reject';
    case ACTIVITIES_ARCHIVE = 'activities.archive';

    // Reservations management
    case RESERVATIONS_VIEW = 'reservations.view';
    case RESERVATIONS_CREATE = 'reservations.create';
    case RESERVATIONS_UPDATE = 'reservations.update';
    case RESERVATIONS_CANCEL = 'reservations.cancel';

    // Reclamations management
    case RECLAMATIONS_VIEW = 'reclamations.view';
    case RECLAMATIONS_VIEW_ALL = 'reclamations.view_all';
    case RECLAMATIONS_CREATE = 'reclamations.create';
    case RECLAMATIONS_UPDATE = 'reclamations.update';
    case RECLAMATIONS_DELETE = 'reclamations.delete';
    case RECLAMATIONS_PROCESS = 'reclamations.process';
}