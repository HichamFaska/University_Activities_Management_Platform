<?php

namespace Tests\Feature\Policies;

use App\Enums\RolePermission;
use App\Models\Permission;
use App\Models\Role;
use App\Models\User;
use App\Policies\UserPolicy;
use App\Services\Authorization\Role\RolePermissionCacheService;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class UserPolicyTest extends TestCase {

    use LazilyRefreshDatabase;

    private UserPolicy $policy;

    protected function setUp(): void {
        parent::setUp();

        $this->policy = new UserPolicy();
    }

    public function test_les_permissions_controlent_les_actions_crud(): void
    {
        $target = User::factory()->create();
        $other = User::factory()->create();
        $authorized = $this->userWithPermissions(
            RolePermission::USERS_VIEW,
            RolePermission::USERS_VIEW_ALL,
            RolePermission::USERS_CREATE,
            RolePermission::USERS_UPDATE,
            RolePermission::USERS_DELETE,
        );

        $this->assertFalse($this->policy->viewAny($other));
        $this->assertFalse($this->policy->create($other));
        $this->assertFalse($this->policy->view($other, $target));
        $this->assertFalse($this->policy->update($other, $target));
        $this->assertFalse($this->policy->delete($other, $target));

        $this->assertTrue($this->policy->viewAny($authorized));
        $this->assertTrue($this->policy->create($authorized));
        $this->assertTrue($this->policy->view($authorized, $target));
        $this->assertTrue($this->policy->update($authorized, $target));
        $this->assertTrue($this->policy->delete($authorized, $target));
    }

    public function test_view_all_controle_la_liste_et_view_controle_le_profil(): void
    {
        $target = User::factory()->create();
        $profileViewer = $this->userWithPermissions(RolePermission::USERS_VIEW);
        $listViewer = $this->userWithPermissions(RolePermission::USERS_VIEW_ALL);

        $this->assertFalse($this->policy->viewAny($profileViewer));
        $this->assertTrue($this->policy->view($profileViewer, $target));

        $this->assertTrue($this->policy->viewAny($listViewer));
        $this->assertFalse($this->policy->view($listViewer, $target));
    }

    public function test_les_permissions_controlent_le_blocage_et_le_deblocage(): void
    {
        $target = User::factory()->create();
        $other = User::factory()->create();
        $authorized = $this->userWithPermissions(
            RolePermission::USERS_BLOCK,
            RolePermission::USERS_UNBLOCK,
        );

        $this->assertFalse($this->policy->block($other, $target));
        $this->assertFalse($this->policy->unblock($other, $target));

        $this->assertTrue($this->policy->block($authorized, $target));
        $this->assertTrue($this->policy->unblock($authorized, $target));
    }

    public function test_la_permission_assign_roles_est_requise_pour_changer_un_role(): void
    {
        $target = User::factory()->create();
        $other = User::factory()->create();
        $authorized = $this->userWithPermissions(RolePermission::USERS_ASSIGN_ROLES);

        $this->assertFalse($this->policy->assignRoles($other, $target));
        $this->assertTrue($this->policy->assignRoles($authorized, $target));
        $this->assertFalse($this->policy->assignRoles($authorized, $authorized));
    }

    public function test_la_corbeille_requiert_la_permission_de_suppression(): void
    {
        $target = User::factory()->create();
        $other = User::factory()->create();
        $authorized = $this->userWithPermissions(RolePermission::USERS_DELETE);

        $target->delete();

        $this->assertFalse($this->policy->restore($other, $target));
        $this->assertFalse($this->policy->forceDelete($other, $target));

        $this->assertTrue($this->policy->restore($authorized, $target));
        $this->assertTrue($this->policy->forceDelete($authorized, $target));
    }

    public function test_un_utilisateur_ne_peut_pas_se_supprimer_ni_se_bloquer_soi_meme(): void
    {
        $authorized = $this->userWithPermissions(
            RolePermission::USERS_BLOCK,
            RolePermission::USERS_UNBLOCK,
            RolePermission::USERS_DELETE,
        );

        $this->assertFalse($this->policy->delete($authorized, $authorized));
        $this->assertFalse($this->policy->block($authorized, $authorized));
        $this->assertFalse($this->policy->unblock($authorized, $authorized));
        $this->assertFalse($this->policy->forceDelete($authorized, $authorized));
    }

    private function userWithPermissions(RolePermission ...$permissions): User
    {
        $role = Role::create(['name' => 'R��le '.uniqid()]);

        foreach ($permissions as $permission) {
            $model = Permission::firstOrCreate(['name' => $permission->value]);
            $role->permissions()->attach($model);
        }

        app(RolePermissionCacheService::class)->forget($role);

        return User::factory()->create(['role_id' => $role->id]);
    }
}
