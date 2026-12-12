<?php

namespace App\Services;

use App\Models\Position;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class PositionService {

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
        $position->permissions()->detach();
        $position->memberships()->detach();

        return (bool) $position->delete();
    }
}
