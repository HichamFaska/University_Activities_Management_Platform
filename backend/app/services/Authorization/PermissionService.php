<?php

namespace App\Services\Authorization;

use App\Enums\MembershipStatus;
use App\Models\Mandate;
use App\Models\User;
use App\Services\Authorization\Role\RolePermissionCacheService;
use App\Services\Authorization\Position\PositionPermissionCacheService;

class PermissionService {

    public function __construct(
        private readonly RolePermissionCacheService $rolePermissionCache,
        private readonly PositionPermissionCacheService $positionPermissionCache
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
        $permissions = [];

        if ($user->role) {
            $permissions = $this->rolePermissionCache->get($user->role);
        }

        $mandates = Mandate::query()
            ->whereHas('membership', function ($query) use ($user) {
                $query->where('user_id', $user->id)
                    ->where('status', MembershipStatus::ACTIVE->value);
            })
            ->where('start_at', '<=', now())
            ->where(function ($query) {
                $query->whereNull('end_at')
                    ->orWhereDate('end_at', '>=', today());
            })
            ->with('position')
            ->get();

        foreach ($mandates as $mandate) {
            $permissions = array_merge(
                $permissions,
                $this->positionPermissionCache->get($mandate->position)
            );
        }

        return array_flip(array_unique($permissions));
    }
}
