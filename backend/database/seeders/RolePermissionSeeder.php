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
                RolePermission::USERS_CREATE->value,
                RolePermission::USERS_BLOCK->value,
                RolePermission::USERS_UNBLOCK->value,
                RolePermission::USERS_DELETE->value,
            ],
        ];

        foreach ($permissions as $roleName => $permissionNames) {
            $role = Role::where('name', $roleName)->firstOrFail();

            $permissionIds = Permission::whereIn('name', $permissionNames)
                ->pluck('id')
                ->all();

            $this->rolePermissionService->syncWithoutDetaching($role, $permissionIds);
        }
    }
}
