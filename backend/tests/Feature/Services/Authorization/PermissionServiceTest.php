<?php

namespace Tests\Feature\Services\Authorization;

use App\Models\Permission;
use App\Models\Role;
use App\Models\User;
use App\Services\Authorization\PermissionService;
use App\Services\Authorization\RolePermissionService;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Tests\TestCase;

class PermissionServiceTest extends TestCase
{
    use LazilyRefreshDatabase;

    private PermissionService $permissions;

    private RolePermissionService $rolePermissions;

    protected function setUp(): void
    {
        parent::setUp();

        Cache::flush();

        $this->permissions = app(PermissionService::class);
        $this->rolePermissions = app(RolePermissionService::class);
    }

    public function test_has_permission_returns_true_only_when_the_role_owns_it(): void
    {
        $user = $this->userWithPermissions(['users.view']);

        $this->assertTrue($this->permissions->hasPermission($user, 'users.view'));
        $this->assertFalse($this->permissions->hasPermission($user, 'users.delete'));
    }

    public function test_has_any_permission_returns_true_when_at_least_one_matches(): void
    {
        $user = $this->userWithPermissions(['users.view']);

        $this->assertTrue($this->permissions->hasAnyPermission($user, ['users.create', 'users.view']));
        $this->assertFalse($this->permissions->hasAnyPermission($user, ['users.create', 'users.delete']));
    }

    public function test_has_all_permissions_requires_every_permission(): void
    {
        $user = $this->userWithPermissions(['users.view', 'users.create']);

        $this->assertTrue($this->permissions->hasAllPermissions($user, ['users.view', 'users.create']));
        $this->assertFalse($this->permissions->hasAllPermissions($user, ['users.view', 'users.delete']));
    }

    public function test_user_without_permissions_cannot_do_anything(): void
    {
        $user = $this->userWithPermissions([]);

        $this->assertFalse($this->permissions->hasPermission($user, 'users.view'));
        $this->assertFalse($this->permissions->hasAnyPermission($user, ['users.view']));
        $this->assertFalse($this->permissions->hasAllPermissions($user, ['users.view']));
    }

    public function test_user_can_uses_the_permission_service_through_the_gate(): void
    {
        $user = $this->userWithPermissions(['users.view']);

        $this->assertTrue($user->can('users.view'));
        $this->assertFalse($user->can('users.delete'));
    }

    public function test_user_helpers_delegate_to_the_permission_service(): void
    {
        $user = $this->userWithPermissions(['users.view', 'users.create']);

        $this->assertTrue($user->hasPermission('users.view'));
        $this->assertTrue($user->hasAnyPermission(['users.view', 'users.delete']));
        $this->assertTrue($user->hasAllPermissions(['users.view', 'users.create']));
        $this->assertFalse($user->hasPermission('users.delete'));
    }

    /**
     * @param  array<int, string>  $permissionNames
     */
    private function userWithPermissions(array $permissionNames): User
    {
        $role = Role::create(['name' => 'admin']);

        $permissionIds = collect($permissionNames)
            ->map(fn (string $name) => Permission::create(['name' => $name])->id)
            ->all();

        $this->rolePermissions->sync($role, $permissionIds);

        return User::factory()->create(['role_id' => $role->id]);
    }
}
