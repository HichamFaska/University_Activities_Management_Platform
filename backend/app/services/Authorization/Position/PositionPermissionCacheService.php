<?php

namespace App\Services\Authorization\Position;

use App\Models\Position;
use Illuminate\Support\Facades\Cache;

class PositionPermissionCacheService {

    public function getCacheKey(int $positionId): string {
        return "permissions:position:{$positionId}";
    }

    public function get(Position $position): array {
        $key = $this->getCacheKey((int) $position->getKey());

        return Cache::rememberForever($key, function () use ($position) {
            return $position->permissions()
                ->pluck('name')
                ->values()
                ->all();
        });
    }

    public function forget(Position $position): void {
        Cache::forget(
            $this->getCacheKey((int) $position->getKey())
        );
    }

    public function refresh(Position $position): array {
        $this->forget($position);

        return $this->get($position);
    }
}