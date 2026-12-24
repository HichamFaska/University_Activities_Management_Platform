<?php

namespace Tests\Feature\Policies;

use App\Enums\RolePermission;
use App\Models\Permission;
use App\Models\Role;
use App\Models\User;
use App\Models\UserInvitation;
use App\Policies\UserInvitationPolicy;
use App\Services\Authorization\Role\RolePermissionCacheService;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class UserInvitationPolicyTest extends TestCase {

    use LazilyRefreshDatabase;

    private UserInvitationPolicy $policy;

    protected function setUp(): void {
        parent::setUp();

        $this->policy = new UserInvitationPolicy();
    }

    public function test_la_permission_invitations_create_controle_la_creation_et_la_revocation(): void
    {
        $invitation = UserInvitation::create([
            'user_id' => User::factory()->create()->id,
            'token' => hash('sha256', 'token'),
            'expires_at' => now()->addDay(),
        ]);

        $other = User::factory()->create();
        $authorized = $this->userWithPermissions(RolePermission::INVITATIONS_CREATE);

        $this->assertFalse($this->policy->create($other));
        $this->assertFalse($this->policy->revoke($other, $invitation));

        $this->assertTrue($this->policy->create($authorized));
        $this->assertTrue($this->policy->revoke($authorized, $invitation));
    }

    private function userWithPermissions(RolePermission ...$permissions): User
    {
        $role = Role::create(['name' => 'Rôle '.uniqid()]);

        foreach ($permissions as $permission) {
            $model = Permission::firstOrCreate(['name' => $permission->value]);
            $role->permissions()->attach($model);
        }

        app(RolePermissionCacheService::class)->forget($role);

        return User::factory()->create(['role_id' => $role->id]);
    }
}
