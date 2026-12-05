<?php

namespace Database\Seeders;

use App\Enums\RolePermission;
use App\Models\Permission;
use Illuminate\Database\Seeder;

class PermissionSeeder extends Seeder {

    public function run(): void {
        foreach (RolePermission::cases() as $permission) {
            Permission::firstOrCreate(
                ['name' => $permission->value]
            );
        }
    }
}