<?php

namespace App\Services;

use App\Models\Filiere;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class FiliereService {

    public function paginate(array $filters = [], int $perPage = 10): LengthAwarePaginator {
        return Filiere::query()
            ->withCount('students')
            ->search($filters['search'] ?? null)
            ->orderBy('code')
            ->paginate($perPage);
    }

    public function create(array $data): Filiere {
        return Filiere::create($data);
    }

    public function update(Filiere $filiere, array $data): Filiere {
        $filiere->update($data);

        return $filiere->refresh();
    }

    public function delete(Filiere $filiere): bool {
        return (bool) $filiere->delete();
    }
}