<?php

namespace Tests\Feature\Policies;

use App\Enums\RolePermission;
use App\Models\Permission;
use App\Models\Role;
use App\Models\User;
use App\Policies\RolePolicy;
use App\Services\Authorization\Role\RolePermissionCacheService;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class RolePolicyTest extends TestCase {

    use LazilyRefreshDatabase;

    private RolePolicy $policy;

    protected function setUp(): void {
        parent::setUp();

        $this->policy = new RolePolicy();
    }

    public function test_les_permissions_controlent_les_actions_sur_les_roles(): void
    {
        $role = Role::create(['name' => 'moderator']);
        $other = User::factory()->create();
        $authorized = $this->userWithPermissions(
            RolePermission::ROLES_VIEW,
            RolePermission::ROLES_CREATE,
            RolePermission::ROLES_UPDATE,
            RolePermission::ROLES_DELETE,
            RolePermission::ROLES_ASSIGN_PERMISSIONS,
        );

        $this->assertFalse($this->policy->viewAny($other));
        $this->assertFalse($this->policy->view($other, $role));
        $this->assertFalse($this->policy->create($other));
        $this->assertFalse($this->policy->update($other, $role));
        $this->assertFalse($this->policy->delete($other, $role));
        $this->assertFalse($this->policy->assignPermissions($other, $role));

        $this->assertTrue($this->policy->viewAny($authorized));
        $this->assertTrue($this->policy->view($authorized, $role));
        $this->assertTrue($this->policy->create($authorized));
        $this->assertTrue($this->policy->update($authorized, $role));
        $this->assertTrue($this->policy->delete($authorized, $role));
        $this->assertTrue($this->policy->assignPermissions($authorized, $role));
    }

    public function test_view_permission_only_allows_consultation(): void
    {
        $role = Role::create(['name' => 'moderator']);
        $viewer = $this->userWithPermissions(RolePermission::ROLES_VIEW);

        $this->assertTrue($this->policy->viewAny($viewer));
        $this->assertTrue($this->policy->view($viewer, $role));
        $this->assertFalse($this->policy->create($viewer));
        $this->assertFalse($this->policy->update($viewer, $role));
        $this->assertFalse($this->policy->delete($viewer, $role));
        $this->assertFalse($this->policy->assignPermissions($viewer, $role));
    }

    private function userWithPermissions(RolePermission ...$permissions): User
    {
        $role = Role::create(['name' => 'Role '.uniqid()]);

        foreach ($permissions as $permission) {
            $model = Permission::firstOrCreate(['name' => $permission->value]);
            $role->permissions()->attach($model);
        }

        app(RolePermissionCacheService::class)->forget($role);

        return User::factory()->create(['role_id' => $role->id]);
    }
}
