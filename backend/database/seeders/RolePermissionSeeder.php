<?php

namespace Database\Seeders;

use App\Enums\RolePermission;
use App\Enums\UserRole;
use App\Models\Permission;
use App\Models\Role;
use App\Services\Authorization\Role\RolePermissionService;
use Illuminate\Database\Seeder;

class RolePermissionSeeder extends Seeder {

    public function __construct(
        private readonly RolePermissionService $rolePermissionService
    ) {}

    public function run(): void {

        $permissions = [

            UserRole::ADMIN->value => [

                RolePermission::USERS_VIEW->value,
                RolePermission::USERS_VIEW_ALL->value,
                RolePermission::USERS_CREATE->value,
                RolePermission::USERS_BLOCK->value,
                RolePermission::USERS_UNBLOCK->value,
                RolePermission::USERS_DELETE->value,
                RolePermission::USERS_UPDATE->value, // ???
                RolePermission::USERS_ASSIGN_ROLES->value,

                RolePermission::INVITATIONS_CREATE->value,

                RolePermission::ROLES_VIEW->value,
                RolePermission::ROLES_CREATE->value,
                RolePermission::ROLES_UPDATE->value,
                RolePermission::ROLES_DELETE->value,
                RolePermission::ROLES_ASSIGN_PERMISSIONS->value, // ??

                RolePermission::POSITIONS_VIEW->value,
                RolePermission::POSITIONS_CREATE->value,
                RolePermission::POSITIONS_UPDATE->value,
                RolePermission::POSITIONS_DELETE->value,
                RolePermission::POSITIONS_ASSIGN_PERMISSIONS->value,

                RolePermission::FILIERES_VIEW->value,
                RolePermission::FILIERES_CREATE->value,
                RolePermission::FILIERES_UPDATE->value,
                RolePermission::FILIERES_DELETE->value,

                RolePermission::SALLES_VIEW->value,
                RolePermission::SALLES_CREATE->value,
                RolePermission::SALLES_UPDATE->value,
                RolePermission::SALLES_DELETE->value,

                RolePermission::CLUBS_VIEW->value,

                RolePermission::MEMBERS_VIEW->value,
                RolePermission::MEMBERSHIPS_VIEW->value,

                RolePermission::ACTIVITIES_VIEW->value,

                RolePermission::RESERVATIONS_VIEW->value,
                RolePermission::RESERVATIONS_CREATE->value,
                RolePermission::RESERVATIONS_UPDATE->value,
                RolePermission::RESERVATIONS_CANCEL->value,

                RolePermission::RECLAMATIONS_VIEW->value,
                RolePermission::RECLAMATIONS_CREATE->value,
                RolePermission::RECLAMATIONS_UPDATE->value,
                RolePermission::RECLAMATIONS_DELETE->value,
                RolePermission::RECLAMATIONS_VIEW_ALL->value,
                RolePermission::RECLAMATIONS_PROCESS->value,
            ],

            UserRole::USER->value => [
                RolePermission::USERS_VIEW->value,

                RolePermission::SALLES_VIEW->value,

                RolePermission::CLUBS_VIEW->value,

                RolePermission::MEMBERS_VIEW->value,
                RolePermission::MEMBERSHIPS_REQUEST->value,

                RolePermission::ACTIVITIES_VIEW->value,

                RolePermission::RESERVATIONS_VIEW->value,

                RolePermission::RECLAMATIONS_VIEW->value,
                RolePermission::RECLAMATIONS_CREATE->value,
                RolePermission::RECLAMATIONS_UPDATE->value,
                RolePermission::RECLAMATIONS_DELETE->value,
            ],

            UserRole::SPONSOR->value => [
                RolePermission::USERS_VIEW->value,

                RolePermission::SALLES_VIEW->value,

                RolePermission::CLUBS_VIEW->value,

                RolePermission::MEMBERS_VIEW->value,

                RolePermission::ACTIVITIES_VIEW->value,
                RolePermission::ACTIVITIES_VALIDATE->value,
                RolePermission::ACTIVITIES_REJECT->value,

                RolePermission::RECLAMATIONS_VIEW->value,
                RolePermission::RECLAMATIONS_CREATE->value,
                RolePermission::RECLAMATIONS_UPDATE->value,
                RolePermission::RECLAMATIONS_DELETE->value,
            ],

            UserRole::ADE->value => [
                RolePermission::USERS_VIEW->value,

                RolePermission::SALLES_VIEW->value,

                RolePermission::CLUBS_VIEW->value,
                RolePermission::MEMBERS_VIEW->value,

                RolePermission::ACTIVITIES_VIEW->value,
                RolePermission::ACTIVITIES_VALIDATE->value,
                RolePermission::ACTIVITIES_REJECT->value,

                RolePermission::RECLAMATIONS_VIEW->value,
                RolePermission::RECLAMATIONS_CREATE->value,
                RolePermission::RECLAMATIONS_UPDATE->value,
                RolePermission::RECLAMATIONS_DELETE->value,
            ],

            UserRole::EXTRACURRICULAR_MANAGER->value => [
                RolePermission::USERS_VIEW->value,

                RolePermission::SALLES_VIEW->value,

                RolePermission::CLUBS_VIEW->value,
                RolePermission::CLUBS_CREATE->value,
                RolePermission::CLUBS_UPDATE->value,
                RolePermission::CLUBS_DELETE->value,

                RolePermission::MEMBERS_VIEW->value,
                RolePermission::MEMBERS_CREATE->value,
                RolePermission::MEMBERS_UPDATE->value,
                RolePermission::MEMBERS_DELETE->value,
                RolePermission::MEMBERSHIPS_VIEW->value,

                RolePermission::ACTIVITIES_VIEW->value,
                RolePermission::ACTIVITIES_VALIDATE->value,
                RolePermission::ACTIVITIES_REJECT->value,

                RolePermission::RECLAMATIONS_VIEW->value,
                RolePermission::RECLAMATIONS_CREATE->value,
                RolePermission::RECLAMATIONS_UPDATE->value,
                RolePermission::RECLAMATIONS_DELETE->value,
                RolePermission::RECLAMATIONS_VIEW_ALL->value,
                RolePermission::RECLAMATIONS_PROCESS->value,
            ],

            UserRole::VICE_DIRECTOR->value => [
                RolePermission::USERS_VIEW->value,

                RolePermission::SALLES_VIEW->value,

                RolePermission::CLUBS_VIEW->value,

                RolePermission::MEMBERS_VIEW->value,

                RolePermission::ACTIVITIES_VIEW->value,
                RolePermission::ACTIVITIES_VALIDATE->value,
                RolePermission::ACTIVITIES_REJECT->value,

                RolePermission::RECLAMATIONS_VIEW->value,
                RolePermission::RECLAMATIONS_CREATE->value,
                RolePermission::RECLAMATIONS_UPDATE->value,
                RolePermission::RECLAMATIONS_DELETE->value,
            ],

            UserRole::GENERAL_SECRETARY->value => [
                RolePermission::USERS_VIEW->value,

                RolePermission::SALLES_VIEW->value,

                RolePermission::CLUBS_VIEW->value,

                RolePermission::MEMBERS_VIEW->value,

                RolePermission::ACTIVITIES_VIEW->value,
                RolePermission::ACTIVITIES_VALIDATE->value,
                RolePermission::ACTIVITIES_REJECT->value,
                RolePermission::ACTIVITIES_ARCHIVE->value,

                RolePermission::RECLAMATIONS_VIEW->value,
                RolePermission::RECLAMATIONS_CREATE->value,
                RolePermission::RECLAMATIONS_UPDATE->value,
                RolePermission::RECLAMATIONS_DELETE->value,
            ],
        ];

        foreach ($permissions as $roleName => $permissionNames) {
            $role = Role::where('name', $roleName)->firstOrFail();

            $permissionIds = Permission::whereIn('name', $permissionNames)
                ->pluck('id')
                ->all();

            $this->rolePermissionService->sync($role, $permissionIds);
        }
    }
}
