<?php

namespace App\Services\Authorization\Position;

use App\Models\Permission;
use App\Models\Position;

class PositionPermissionService {
    
    public function __construct(
        private readonly PositionPermissionCacheService $positionPermissionCache
    ) {}

    public function sync(Position $position, array $permissionIds): void {
        $position->permissions()->sync($permissionIds);

        $this->positionPermissionCache->forget($position);
    }

    public function syncWithoutDetaching(Position $position, array $permissionIds): void {
        $position->permissions()->syncWithoutDetaching($permissionIds);

        $this->positionPermissionCache->forget($position);
    }

    public function syncNames(Position $position, array $permissionNames): void {
        $permissionIds = Permission::query()
            ->whereIn('name', $permissionNames)
            ->pluck('id')
            ->all();

        $this->sync($position, $permissionIds);
    }
}