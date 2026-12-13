<?php

namespace Tests\Feature\Services\Authorization;

use App\Models\Permission;
use App\Models\Role;
use App\Services\Authorization\Role\RolePermissionCacheService;
use App\Services\Authorization\Role\RolePermissionService;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Tests\TestCase;

class RolePermissionServiceTest extends TestCase
{
    use LazilyRefreshDatabase;

    private RolePermissionService $service;

    private RolePermissionCacheService $cache;

    protected function setUp(): void
    {
        parent::setUp();

        Cache::flush();

        $this->service = app(RolePermissionService::class);
        $this->cache = app(RolePermissionCacheService::class);
    }

    public function test_sync_attaches_the_permissions_and_invalidates_the_cache(): void
    {
        $role = $this->role();
        $view = $this->permission('users.view');
        $create = $this->permission('users.create');

        $this->assertSame([], $this->cache->get($role));

        $this->service->sync($role, [$view->id, $create->id]);

        $this->assertEqualsCanonicalizing(
            ['users.view', 'users.create'],
            $this->cache->get($role),
        );

        $this->assertDatabaseHas('permission_role', [
            'role_id' => $role->id,
            'permission_id' => $view->id,
        ]);
    }

    public function test_sync_names_resolves_the_permission_names(): void
    {
        $role = $this->role();
        $this->permission('users.view');

        $this->service->syncNames($role, ['users.view']);

        $this->assertSame(['users.view'], $this->cache->get($role));
    }

    public function test_sync_with_an_empty_list_clears_the_permissions(): void
    {
        $role = $this->role();
        $permission = $this->permission('users.view');

        $this->service->sync($role, [$permission->id]);

        $this->assertNotSame([], $this->cache->get($role));

        $this->service->sync($role, []);

        $this->assertSame([], $this->cache->get($role));
        $this->assertDatabaseCount('permission_role', 0);
    }

    public function test_sync_only_keeps_the_given_permissions(): void
    {
        $role = $this->role();
        $view = $this->permission('users.view');
        $create = $this->permission('users.create');

        $this->service->sync($role, [$view->id, $create->id]);
        $this->service->sync($role, [$create->id]);

        $this->assertSame(['users.create'], $this->cache->get($role));
    }

    public function test_sync_without_detaching_adds_permissions_and_keeps_the_existing_ones(): void
    {
        $role = $this->role();
        $view = $this->permission('users.view');
        $create = $this->permission('users.create');

        $this->service->sync($role, [$view->id]);

        $this->assertSame(['users.view'], $this->cache->get($role));

        $this->service->syncWithoutDetaching($role, [$create->id]);

        $this->assertEqualsCanonicalizing(
            ['users.view', 'users.create'],
            $this->cache->get($role),
        );
    }

    private function role(): Role
    {
        return Role::create(['name' => 'admin']);
    }

    private function permission(string $name): Permission
    {
        return Permission::create(['name' => $name]);
    }
}
