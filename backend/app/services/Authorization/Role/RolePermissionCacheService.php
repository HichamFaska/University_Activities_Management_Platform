<?php

namespace App\Services\Authorization\Role;

use App\Models\Role;
use Illuminate\Support\Facades\Cache;

class RolePermissionCacheService {

    public function getCacheKey(int $roleId): string {
        return "permissions:role:{$roleId}";
    }

    public function get(Role $role): array {
        $key = $this->getCacheKey((int) $role->getKey());

        return Cache::rememberForever($key, function () use ($role) {
            return $role->permissions()
                ->pluck('name')
                ->values()
                ->all();
        });
    }

    public function forget(Role $role): void {
        Cache::forget(
            $this->getCacheKey((int) $role->getKey())
        );
    }

    public function refresh(Role $role): array {
        $this->forget($role);

        return $this->get($role);
    }
}
