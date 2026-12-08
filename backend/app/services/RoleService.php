<?php

namespace App\Services;

use App\Models\Role;
use Illuminate\Database\Eloquent\Collection;

class RoleService {

    public function index(): Collection {
        return Role::withCount(["permissions", "users"])
            ->orderBy("name")
            ->get();
    }

    public function create(array $data): Role {
        return Role::create($data);
    }

    public function update(Role $role, array $data): bool{
        return (bool) $role->update($data);
    }

    public function delete(Role $role): bool {
        
        if ($role->users()->exists()) {
            return false;
        }
        
        return (bool) $role->delete();
    }
}