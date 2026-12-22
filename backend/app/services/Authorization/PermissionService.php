<?php

namespace App\Services\Authorization;

use App\Enums\MemberStatus;
use App\Models\Club;
use App\Models\Mandate;
use App\Models\User;
use App\Services\Authorization\Role\RolePermissionCacheService;
use App\Services\Authorization\Position\PositionPermissionCacheService;

class PermissionService {

    public function __construct(
        private readonly RolePermissionCacheService $rolePermissionCache,
        private readonly PositionPermissionCacheService $positionPermissionCache
    ) {}

    public function hasPermission(User $user, string $permission, ?Club $club = null): bool {
        $permissions = $this->getUserPermissions($user, $club);

        return isset($permissions[$permission]);
    }

    public function hasAnyPermission(User $user, array $permissions, ?Club $club = null): bool {
        $userPermissions = $this->getUserPermissions($user, $club);

        foreach ($permissions as $permission) {
            if (isset($userPermissions[$permission])) {
                return true;
            }
        }

        return false;
    }

    public function hasAllPermissions(User $user, array $permissions, ?Club $club = null): bool {
        $userPermissions = $this->getUserPermissions($user, $club);

        foreach ($permissions as $permission) {
            if (! isset($userPermissions[$permission])) {
                return false;
            }
        }

        return true;
    }

    private function getUserPermissions(User $user, ?Club $club = null): array {
        $permissions = [];

        if ($user->role) {
            $permissions = $this->rolePermissionCache->get($user->role);
        }

        $mandates = Mandate::query()
            ->where('user_id', $user->id)
            ->when($club, fn ($query) => $query->where('club_id', $club->id))
            ->whereHas('club.users', function ($query) use ($user) {
                $query->where('users.id', $user->id)
                    ->where('club_user.status', MemberStatus::ACTIVE->value);
            })
            ->active(today())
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
