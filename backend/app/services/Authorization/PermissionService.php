<?php

namespace App\Services\Authorization;

use App\Models\User;

class PermissionService {

    public function __construct(
        private readonly PermissionCacheService $permissionCache
    ) {}

    public function hasPermission(User $user, string $permission): bool {
        $permissions = $this->getUserPermissions($user);

        return isset($permissions[$permission]);
    }

    public function hasAnyPermission(User $user, array $permissions): bool {
        $userPermissions = $this->getUserPermissions($user);

        foreach ($permissions as $permission) {
            if (isset($userPermissions[$permission])) {
                return true;
            }
        }

        return false;
    }

    public function hasAllPermissions(User $user, array $permissions): bool {
        $userPermissions = $this->getUserPermissions($user);

        foreach ($permissions as $permission) {
            if (! isset($userPermissions[$permission])) {
                return false;
            }
        }

        return true;
    }

    private function getUserPermissions(User $user): array {
        if (! $user->role) {
            return [];
        }

        return array_flip(
            $this->permissionCache->get($user->role)
        );
    }
}
