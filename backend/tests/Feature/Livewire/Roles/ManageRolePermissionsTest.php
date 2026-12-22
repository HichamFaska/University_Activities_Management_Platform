<?php

namespace Tests\Feature\Livewire\Roles;

use App\Enums\RolePermission;
use App\Livewire\Roles\ManageRolePermissions;
use App\Models\Permission;
use App\Models\Role;
use App\Models\User;
use App\Services\Authorization\Role\RolePermissionCacheService;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Livewire\Livewire;
use Tests\TestCase;

class ManageRolePermissionsTest extends TestCase
{
    use LazilyRefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Cache::flush();

        $this->withoutVite();

        $this->actingAs($this->createAuthorizedUser());
    }

    public function test_available_permissions_are_displayed_with_their_translations(): void
    {
        $role = Role::create(['name' => 'admin']);

        Permission::create(['name' => 'users.view']);
        Permission::create(['name' => 'users.create']);

        Livewire::test(ManageRolePermissions::class, ['role' => $role])
            ->assertSee('Permissions du rôle')
            ->assertSee('admin')
            ->assertSee('Utilisateurs')
            ->assertSee('Voir le profil')
            ->assertSee('Créer un utilisateur')
            ->assertDontSee('users.view')
            ->assertDontSee('users.create');
    }

    public function test_every_permission_has_a_french_translation(): void
    {
        foreach (RolePermission::cases() as $permission) {
            $key = 'permissions.'.$permission->value;

            $this->assertNotSame(
                $key,
                trans($key, [], 'fr'),
                "Missing French translation for [{$permission->value}].",
            );
        }
    }

    public function test_assigned_permissions_are_loaded(): void
    {
        $role = Role::create(['name' => 'admin']);
        $view = Permission::create(['name' => 'users.view']);
        Permission::create(['name' => 'users.create']);

        $role->permissions()->sync([$view->id]);

        Livewire::test(ManageRolePermissions::class, ['role' => $role])
            ->assertSet('form.permissions', [(string) $view->id])
            ->assertSee('Voir le profil')
            ->assertSee('Créer un utilisateur');
    }

    public function test_permissions_can_be_attributed(): void
    {
        $role = Role::create(['name' => 'admin']);
        $view = Permission::create(['name' => 'users.view']);
        $create = Permission::create(['name' => 'users.create']);

        $role->permissions()->sync([$view->id]);

        Livewire::test(ManageRolePermissions::class, ['role' => $role])
            ->set('form.permissions', [(string) $view->id, (string) $create->id])
            ->call('save')
            ->assertHasNoErrors()
            ->assertDispatched('toast-show', fn (string $name, array $params): bool => $params['slots']['heading'] === 'Permissions mises à jour' && $params['dataset']['variant'] === 'success')
            ->assertDispatched('role-permissions-updated');

        $this->assertDatabaseHas('permission_role', [
            'role_id' => $role->id,
            'permission_id' => $create->id,
        ]);
    }

    public function test_permissions_can_be_removed(): void
    {
        $role = Role::create(['name' => 'admin']);
        $view = Permission::create(['name' => 'users.view']);
        $create = Permission::create(['name' => 'users.create']);

        $role->permissions()->sync([$view->id, $create->id]);

        Livewire::test(ManageRolePermissions::class, ['role' => $role])
            ->set('form.permissions', [(string) $view->id])
            ->call('save')
            ->assertHasNoErrors();

        $this->assertDatabaseHas('permission_role', [
            'role_id' => $role->id,
            'permission_id' => $view->id,
        ]);

        $this->assertDatabaseMissing('permission_role', [
            'role_id' => $role->id,
            'permission_id' => $create->id,
        ]);
    }

    public function test_unknown_permission_is_rejected_and_existing_permissions_are_kept(): void
    {
        $role = Role::create(['name' => 'admin']);
        $view = Permission::create(['name' => 'users.view']);

        $role->permissions()->sync([$view->id]);

        Livewire::test(ManageRolePermissions::class, ['role' => $role])
            ->set('form.permissions', [(string) $view->id, 999999])
            ->call('save')
            ->assertHasErrors('form.permissions.1');

        $this->assertDatabaseHas('permission_role', [
            'role_id' => $role->id,
            'permission_id' => $view->id,
        ]);

        $this->assertSame(1, $role->permissions()->count());
    }

    public function test_permission_cache_is_invalidated_after_saving(): void
    {
        $role = Role::create(['name' => 'admin']);
        $view = Permission::create(['name' => 'users.view']);
        $cache = app(RolePermissionCacheService::class);

        $this->assertSame([], $cache->get($role));

        Livewire::test(ManageRolePermissions::class, ['role' => $role])
            ->set('form.permissions', [(string) $view->id])
            ->call('save')
            ->assertHasNoErrors();

        $this->assertSame(['users.view'], $cache->get($role));
    }

    public function test_a_user_without_permission_cannot_manage_role_permissions(): void
    {
        $role = Role::create(['name' => 'moderator']);
        $view = Permission::create(['name' => 'users.view']);

        $this->actingAs(User::factory()->create());

        Livewire::test(ManageRolePermissions::class, ['role' => $role])
            ->assertForbidden();

        $this->actingAs($this->createAuthorizedUser(RolePermission::ROLES_VIEW));

        Livewire::test(ManageRolePermissions::class, ['role' => $role])
            ->set('form.permissions', [(string) $view->id])
            ->call('save')
            ->assertForbidden();

        $this->assertSame(0, $role->permissions()->count());
    }

    private function createAuthorizedUser(RolePermission ...$permissions): User
    {
        if ($permissions === []) {
            $permissions = [
                RolePermission::ROLES_VIEW,
                RolePermission::ROLES_ASSIGN_PERMISSIONS,
            ];
        }

        $role = Role::create(['name' => 'Role '.uniqid()]);

        foreach ($permissions as $permission) {
            $model = Permission::firstOrCreate(['name' => $permission->value]);
            $role->permissions()->attach($model);
        }

        app(RolePermissionCacheService::class)->forget($role);

        return User::factory()->create(['role_id' => $role->id]);
    }
}
