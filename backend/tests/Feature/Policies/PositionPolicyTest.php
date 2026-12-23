<?php

namespace Tests\Feature\Policies;

use App\Enums\RolePermission;
use App\Models\Permission;
use App\Models\Position;
use App\Models\Role;
use App\Models\User;
use App\Policies\PositionPolicy;
use App\Services\Authorization\Role\RolePermissionCacheService;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class PositionPolicyTest extends TestCase {

    use LazilyRefreshDatabase;

    private PositionPolicy $policy;

    protected function setUp(): void {
        parent::setUp();

        $this->policy = new PositionPolicy();
    }

    public function test_les_permissions_controlent_les_actions_sur_les_postes(): void
    {
        $position = Position::create(['name' => 'Président']);
        $other = User::factory()->create();
        $authorized = $this->userWithPermissions(
            RolePermission::POSITIONS_VIEW,
            RolePermission::POSITIONS_CREATE,
            RolePermission::POSITIONS_UPDATE,
            RolePermission::POSITIONS_DELETE,
            RolePermission::POSITIONS_ASSIGN_PERMISSIONS,
        );

        $this->assertFalse($this->policy->viewAny($other));
        $this->assertFalse($this->policy->view($other, $position));
        $this->assertFalse($this->policy->create($other));
        $this->assertFalse($this->policy->update($other, $position));
        $this->assertFalse($this->policy->delete($other, $position));
        $this->assertFalse($this->policy->assignPermissions($other, $position));

        $this->assertTrue($this->policy->viewAny($authorized));
        $this->assertTrue($this->policy->view($authorized, $position));
        $this->assertTrue($this->policy->create($authorized));
        $this->assertTrue($this->policy->update($authorized, $position));
        $this->assertTrue($this->policy->delete($authorized, $position));
        $this->assertTrue($this->policy->assignPermissions($authorized, $position));
    }

    public function test_view_permission_only_allows_consultation(): void
    {
        $position = Position::create(['name' => 'Président']);
        $viewer = $this->userWithPermissions(RolePermission::POSITIONS_VIEW);

        $this->assertTrue($this->policy->viewAny($viewer));
        $this->assertTrue($this->policy->view($viewer, $position));
        $this->assertFalse($this->policy->create($viewer));
        $this->assertFalse($this->policy->update($viewer, $position));
        $this->assertFalse($this->policy->delete($viewer, $position));
        $this->assertFalse($this->policy->assignPermissions($viewer, $position));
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
