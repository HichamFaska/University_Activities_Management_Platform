<?php

namespace App\Services;

use App\Models\Salle;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

class SalleService {

    public function paginate(array $filters = [], int $perPage = 10): LengthAwarePaginator {
        return Salle::query()
            ->search($filters['search'] ?? null)
            ->ofType($filters['type'] ?? null)
            ->filterByAvailability($filters['is_available'] ?? null)
            ->orderBy('name')
            ->paginate($perPage);
    }

    public function all(): Collection {
        return Salle::query()
            ->orderBy('name')
            ->get();
    }

    public function available(): Collection {
        return Salle::query()
            ->where('is_available', true)
            ->orderBy('name')
            ->get();
    }

    public function find(int $id): Salle {
        return Salle::query()->findOrFail($id);
    }

    public function create(array $data): Salle {
        return Salle::create($data);
    }

    public function update(Salle $salle, array $data): Salle {
        $salle->update($data);

        return $salle->refresh();
    }

    public function toggleAvailability(Salle $salle): Salle {
        $salle->update([
            'is_available' => ! $salle->is_available,
        ]);

        return $salle->refresh();
    }

    public function delete(Salle $salle): bool {
        return (bool) $salle->delete();
    }

    public function trashed(array $filters = [], int $perPage = 10): LengthAwarePaginator {
        return Salle::onlyTrashed()
            ->search($filters['search'] ?? null)
            ->ofType($filters['type'] ?? null)
            ->latest('deleted_at')
            ->paginate($perPage);
    }

    public function restore(int $id): bool {
        $salle = Salle::onlyTrashed()->findOrFail($id);

        return (bool) $salle->restore();
    }

    public function forceDelete(int $id): bool {
        $salle = Salle::onlyTrashed()->findOrFail($id);

        return (bool) $salle->forceDelete();
    }
}
