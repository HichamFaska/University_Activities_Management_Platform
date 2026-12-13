<?php

namespace App\Services\Authorization\Position;

use App\Models\Position;

class PositionPermissionService {
    
    public function __construct(
        private readonly PositionPermissionCacheService $positionPermissionCache
    ) {}

    public function sync(Position $position, array $permissionIds): void {
        $position->permissions()->sync($permissionIds);

        $this->positionPermissionCache->forget($position);
    }
}