<?php

namespace App\Services;

use App\Models\Position;
use App\Services\Authorization\Position\PositionPermissionCacheService;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class PositionService {

    public function __construct(
        private readonly PositionPermissionCacheService $positionPermissionCache
    ) {}

    public function paginate(int $perPage = 10): LengthAwarePaginator {
        return Position::query()
            ->withCount('permissions')
            ->orderBy('name')
            ->paginate($perPage);
    }

    public function create(array $data): Position {
        return Position::create($data);
    }

    public function update(Position $position, array $data): Position {
        $position->update($data);

        return $position->refresh();
    }

    public function delete(Position $position): bool {
        $deleted = (bool) $position->delete();

        if ($deleted) {
            $this->positionPermissionCache->forget($position);
        }

        return $deleted;
    }
}
