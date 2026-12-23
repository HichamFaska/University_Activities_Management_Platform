<?php

namespace App\Services;

use App\Enums\MemberStatus;
use App\Models\Club;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class ClubService {

    public function __construct(
        private readonly FileStorageService $fileStorage
    ) {}

    public function paginate(array $filters = [], int $perPage = 15): LengthAwarePaginator {
        return Club::query()
            ->withCount(['users' => fn ($query) => $query
                ->where('club_user.status', '!=', MemberStatus::PENDING->value)])
            ->search($filters['search'] ?? null)
            ->latest()
            ->paginate($perPage);
    }

    public function create(array $data): Club {
        return Club::create($data);
    }

    public function update(Club $club, array $data): Club {
        $club->update($data);

        return $club->refresh();
    }

    public function trashed(array $filters = [], int $perPage = 10): LengthAwarePaginator {
        return Club::onlyTrashed()
            ->search($filters['search'] ?? null)
            ->latest('deleted_at')
            ->paginate($perPage);
    }

    public function delete(Club $club): bool {
        return (bool) $club->delete();
    }

    public function restore(string $slug): bool {
        $club = Club::onlyTrashed()
            ->where('slug', $slug)
            ->firstOrFail();

        return (bool) $club->restore();
    }

    public function forceDelete(string $slug): bool {
        $club = Club::onlyTrashed()
            ->where('slug', $slug)
            ->firstOrFail();

        $logo = $club->logo_path;
        $cover = $club->cover_image_path;

        $deleted = (bool) $club->forceDelete();

        if ($deleted) {
            $this->fileStorage->delete($logo);
            $this->fileStorage->delete($cover);
        }

        return $deleted;
    }
}
