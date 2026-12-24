<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Str;

class UserService {

    public function __construct(
        private readonly FileStorageService $fileStorage
    ) {}

    public function paginate(array $filters = [], int $perPage = 15): LengthAwarePaginator {
        return User::query()
            ->with('role')
            ->search($filters['term'] ?? null)
            ->filterByRole($filters['role_id'] ?? null)
            ->filterByStatus($filters['is_active'] ?? null)
            ->filterByVerification($filters['is_verified'] ?? null)
            ->latest()
            ->paginate($perPage);
    }

    public function create(array $data): User {
        return User::create([
            'first_name' => $data['first_name'],
            'last_name' => $data['last_name'],
            'email' => $data['email'],
            'phone' => $data['phone'] ?? null,
            'role_id' => $data['role_id'],
            'password' => Str::password(64),
            'is_student' => false,
            'is_active' => true,
        ]);
    }

    public function update(User $user, array $data) {
        $user->update($data);

        return $user->refresh();
    }

    public function trashed(array $filters = [], int $perPage = 10): LengthAwarePaginator {
        return User::onlyTrashed()
            ->with('role')
            ->search($filters['search'] ?? null)
            ->latest('deleted_at')
            ->paginate($perPage);
    }

    public function toggleStatus(User $user): User {
        $user->update([
            'is_active' => ! $user->is_active,
        ]);

        return $user->refresh();
    }

    public function changeRole(User $user, int $roleId): User {
        $user->update([
            'role_id' => $roleId,
        ]);

        return $user->refresh();
    }

    public function delete(User $user): bool {
        return (bool) $user->delete();
    }

    public function restore(string $uuid): bool {
        $user = User::onlyTrashed()
            ->where('uuid', $uuid)
            ->firstOrFail();

        return (bool) $user->restore();
    }

    public function forceDelete(string $uuid): bool {
        $user = User::onlyTrashed()
            ->where('uuid', $uuid)
            ->firstOrFail();

        $avatar = $user->avatar;

        $deleted = (bool) $user->forceDelete();

        if ($deleted) {
            $this->fileStorage->delete($avatar);
        }

        return $deleted;
    }
}
