<?php

namespace App\Services\Authorization;

use App\Models\Position;

class PositionPermissionService {

    public function sync(Position $position, array $permissionIds): void {
        $position->permissions()->sync($permissionIds);
    }
}
