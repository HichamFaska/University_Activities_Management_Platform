<?php

namespace App\Services\Authorization;

use App\Models\Permission;
use App\Models\Role;

class RolePermissionService {

    public function __construct(
        private readonly PermissionCacheService $permissionCache
    ) {}

    public function sync(Role $role, array $permissionIds): void {
        $role->permissions()->sync($permissionIds);

        $this->permissionCache->forget($role);
    }

    public function syncNames(Role $role, array $permissionNames): void {
        $permissionIds = Permission::query()
            ->whereIn('name', $permissionNames)
            ->pluck('id')
            ->all();

        $this->sync($role, $permissionIds);
    }
}
