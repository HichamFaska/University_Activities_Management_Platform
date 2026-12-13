<?php

namespace Tests\Feature\Services\Authorization;

use App\Models\Permission;
use App\Models\Role;
use App\Services\Authorization\Role\RolePermissionCacheService;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Tests\TestCase;

class PermissionCacheServiceTest extends TestCase
{
    use LazilyRefreshDatabase;

    private RolePermissionCacheService $cache;

    protected function setUp(): void
    {
        parent::setUp();

        Cache::flush();

        $this->cache = app(RolePermissionCacheService::class);
    }

    public function test_get_returns_the_permissions_of_the_role(): void
    {
        $role = $this->role();

        $role->permissions()->attach($this->permission('users.view'));

        $this->assertSame(['users.view'], $this->cache->get($role));
    }

    public function test_get_keeps_the_permissions_cached_until_they_are_forgotten(): void
    {
        $role = $this->role();
        $permission = $this->permission('users.view');

        $role->permissions()->attach($permission);

        $this->cache->get($role);

        $role->permissions()->detach($permission);

        $this->assertSame(['users.view'], $this->cache->get($role));

        $this->cache->forget($role);

        $this->assertSame([], $this->cache->get($role));
    }

    public function test_refresh_reloads_the_permissions_from_the_database(): void
    {
        $role = $this->role();

        $this->cache->get($role);

        $role->permissions()->attach($this->permission('users.view'));

        $this->assertSame([], $this->cache->get($role));
        $this->assertSame(['users.view'], $this->cache->refresh($role));
    }

    public function test_get_uses_a_cache_key_based_on_the_role_id(): void
    {
        $role = $this->role();

        $this->assertSame("permissions:role:{$role->id}", $this->cache->getCacheKey($role->id));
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
