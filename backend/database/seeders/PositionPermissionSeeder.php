<?php

namespace Database\Seeders;

use App\Enums\RolePermission;
use App\Models\Permission;
use App\Models\Position;
use App\Services\Authorization\Position\PositionPermissionService;
use Illuminate\Database\Seeder;

class PositionPermissionSeeder extends Seeder {

    public function __construct(
        private readonly PositionPermissionService $positionPermissionService
    ) {}

    public function run(): void {

        $permissions = [

            'Président' => [
                RolePermission::USERS_VIEW->value,

                RolePermission::CLUBS_VIEW->value,
                RolePermission::CLUBS_UPDATE->value,

                RolePermission::MEMBERS_VIEW->value,
                RolePermission::MEMBERS_CREATE->value,
                RolePermission::MEMBERS_UPDATE->value,
                RolePermission::MEMBERS_DELETE->value,
                RolePermission::MEMBERS_GENERATE_TROMBINOSCOPE->value,
                RolePermission::MEMBERSHIPS_VIEW->value,
                RolePermission::MANDATES_VIEW->value,
                RolePermission::MANDATES_VIEW_HISTORY->value,

                RolePermission::ACTIVITIES_VIEW->value,
                RolePermission::ACTIVITIES_CREATE->value,
                RolePermission::ACTIVITIES_UPDATE->value,
                RolePermission::ACTIVITIES_DELETE->value,
                RolePermission::ACTIVITIES_SUBMIT->value,
                RolePermission::ACTIVITIES_VIEW_PARTICIPANTS->value,

                RolePermission::RESERVATIONS_VIEW->value,
                RolePermission::RESERVATIONS_CREATE->value,
                RolePermission::RESERVATIONS_UPDATE->value,
                RolePermission::RESERVATIONS_CANCEL->value,
            ],

            'Vice-président' => [
                RolePermission::USERS_VIEW->value,

                RolePermission::CLUBS_VIEW->value,

                RolePermission::MEMBERS_VIEW->value,
                RolePermission::MEMBERS_CREATE->value,
                RolePermission::MEMBERS_UPDATE->value,

                RolePermission::MANDATES_VIEW->value,

                RolePermission::ACTIVITIES_VIEW->value,
                RolePermission::ACTIVITIES_VIEW_PARTICIPANTS->value,

                RolePermission::RESERVATIONS_VIEW->value,
            ],

            'Secrétaire' => [
                RolePermission::USERS_VIEW->value,

                RolePermission::CLUBS_VIEW->value,

                RolePermission::MEMBERS_VIEW->value,

                RolePermission::MANDATES_VIEW->value,

                RolePermission::ACTIVITIES_VIEW->value,
                RolePermission::ACTIVITIES_VIEW_PARTICIPANTS->value,

                RolePermission::RESERVATIONS_VIEW->value,
            ],

            'Trésorier' => [
                RolePermission::CLUBS_VIEW->value,

                RolePermission::MEMBERS_VIEW->value,

                RolePermission::MANDATES_VIEW->value,

                RolePermission::ACTIVITIES_VIEW->value,

                RolePermission::RESERVATIONS_VIEW->value,
            ],
        ];

        foreach ($permissions as $positionName => $permissionNames) {
            $position = Position::where('name', $positionName)->firstOrFail();

            $permissionIds = Permission::whereIn('name', $permissionNames)
                ->pluck('id')
                ->all();

            $this->positionPermissionService->syncWithoutDetaching($position, $permissionIds);
        }
    }
}
