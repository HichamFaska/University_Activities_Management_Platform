<?php

namespace Tests\Feature\Services\Authorization;

use App\Models\Permission;
use App\Models\Position;
use App\Models\Role;
use App\Services\Authorization\Position\PositionPermissionCacheService;
use App\Services\Authorization\Position\PositionPermissionService;
use App\Services\Authorization\Role\RolePermissionCacheService;
use App\Services\Authorization\Role\RolePermissionService;
use App\Services\PositionService;
use App\Services\RoleService;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Tests\TestCase;

class AuthorizationCacheInvalidationTest extends TestCase
{
    use LazilyRefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Cache::flush();
    }

    public function test_deleting_a_role_forgets_its_permission_cache(): void
    {
        $role = Role::create(['name' => 'admin']);
        $permission = Permission::create(['name' => 'users.view']);

        app(RolePermissionService::class)->sync($role, [$permission->id]);

        $cache = app(RolePermissionCacheService::class);
        $key = $cache->getCacheKey($role->id);

        $this->assertSame(['users.view'], $cache->get($role));

        $this->assertTrue(app(RoleService::class)->delete($role));

        $this->assertFalse(Cache::has($key));
    }

    public function test_deleting_a_position_forgets_its_permission_cache(): void
    {
        $position = Position::create(['name' => 'Président']);
        $permission = Permission::create(['name' => 'clubs.view']);

        app(PositionPermissionService::class)->sync($position, [$permission->id]);

        $cache = app(PositionPermissionCacheService::class);
        $key = $cache->getCacheKey($position->id);

        $this->assertSame(['clubs.view'], $cache->get($position));

        $this->assertTrue(app(PositionService::class)->delete($position));

        $this->assertFalse(Cache::has($key));
        $this->assertDatabaseMissing('permission_position', [
            'position_id' => $position->id,
        ]);
    }

    public function test_sync_without_detaching_adds_position_permissions_and_keeps_the_existing_ones(): void
    {
        $position = Position::create(['name' => 'Président']);
        $view = Permission::create(['name' => 'users.view']);
        $create = Permission::create(['name' => 'users.create']);

        $service = app(PositionPermissionService::class);
        $cache = app(PositionPermissionCacheService::class);

        $service->sync($position, [$view->id]);

        $this->assertSame(['users.view'], $cache->get($position));

        $service->syncWithoutDetaching($position, [$create->id]);

        $this->assertEqualsCanonicalizing(
            ['users.view', 'users.create'],
            $cache->get($position),
        );
    }

    public function test_sync_only_keeps_the_given_position_permissions(): void
    {
        $position = Position::create(['name' => 'Président']);
        $view = Permission::create(['name' => 'users.view']);
        $create = Permission::create(['name' => 'users.create']);

        $service = app(PositionPermissionService::class);
        $cache = app(PositionPermissionCacheService::class);

        $service->sync($position, [$view->id, $create->id]);

        $this->assertEqualsCanonicalizing(
            ['users.view', 'users.create'],
            $cache->get($position),
        );

        $service->sync($position, [$create->id]);

        $this->assertSame(['users.create'], $cache->get($position));
    }

    public function test_sync_names_resolves_the_position_permission_names(): void
    {
        $position = Position::create(['name' => 'Président']);
        Permission::create(['name' => 'users.view']);

        $service = app(PositionPermissionService::class);
        $cache = app(PositionPermissionCacheService::class);

        $service->syncNames($position, ['users.view']);

        $this->assertSame(['users.view'], $cache->get($position));
    }
}
