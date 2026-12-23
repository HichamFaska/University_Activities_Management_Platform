<?php

namespace Tests\Feature\Livewire\Users;

use App\Enums\RolePermission;
use App\Enums\UserRole;
use App\Livewire\Users\UserIndex;
use App\Models\Permission;
use App\Models\Role;
use App\Models\User;
use App\Services\Authorization\Role\RolePermissionCacheService;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class UserIndexTest extends TestCase
{
    use LazilyRefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
    }

    public function test_guests_are_redirected_to_login(): void
    {
        $this->get(route('users.index'))->assertRedirect(route('login'));
    }

    public function test_administrators_can_see_the_users_page(): void
    {
        $this->actingAs($this->createAdministrator())
            ->get(route('users.index'))
            ->assertOk()
            ->assertSee('Utilisateurs');
    }

    public function test_users_without_view_all_permission_cannot_see_the_users_page(): void
    {
        $user = $this->userWithPermissions(RolePermission::USERS_VIEW);

        $this->actingAs($user)
            ->get(route('users.index'))
            ->assertForbidden();

        $this->actingAs($user)
            ->get(route('users.trash'))
            ->assertForbidden();
    }

    public function test_users_are_displayed_with_their_information(): void
    {
        $administrator = $this->createAdministrator();

        $user = User::factory()->create([
            'first_name' => 'Ada',
            'last_name' => 'Lovelace',
            'email' => 'ada@example.com',
            'phone' => '+33123456789',
            'avatar' => null,
        ]);

        Livewire::actingAs($administrator)
            ->test(UserIndex::class)
            ->assertSee('Ada Lovelace')
            ->assertSee('ada@example.com')
            ->assertSee($user->role->name)
            ->assertSee('Actif')
            ->assertSee('AL');
    }

    public function test_inactive_users_are_displayed_with_a_disabled_status(): void
    {
        $administrator = $this->createAdministrator();

        User::factory()->blocked()->create([
            'first_name' => 'Grace',
            'last_name' => 'Hopper',
        ]);

        Livewire::actingAs($administrator)
            ->test(UserIndex::class)
            ->assertSee('Grace Hopper')
            ->assertSee('Inactif');
    }

    public function test_users_are_paginated_ten_per_page(): void
    {
        $administrator = $this->createAdministrator();

        User::factory()->count(20)->create();

        Livewire::actingAs($administrator)
            ->test(UserIndex::class)
            ->assertViewHas('users', function ($users): bool {
                return $users->count() === 10
                    && $users->total() === 21;
            });
    }

    public function test_an_administrator_can_disable_a_user_account(): void
    {
        $administrator = $this->createAdministrator();
        $user = User::factory()->create();

        Livewire::actingAs($administrator)
            ->test(UserIndex::class)
            ->call('toggleStatus', $user->uuid)
            ->assertDispatched(
                'toast-show',
                fn (string $name, array $params): bool => $params['slots']['heading'] === 'Compte désactivé'
                    && $params['dataset']['variant'] === 'success'
            );

        $this->assertFalse($user->fresh()->isActive());
    }

    public function test_an_administrator_can_enable_a_user_account(): void
    {
        $administrator = $this->createAdministrator();
        $user = User::factory()->blocked()->create();

        Livewire::actingAs($administrator)
            ->test(UserIndex::class)
            ->call('toggleStatus', $user->uuid)
            ->assertDispatched(
                'toast-show',
                fn (string $name, array $params): bool => $params['slots']['heading'] === 'Compte activé'
                    && $params['dataset']['variant'] === 'success'
            );

        $this->assertTrue($user->fresh()->isActive());
    }

    public function test_an_administrator_can_delete_a_user_account(): void
    {
        $administrator = $this->createAdministrator();
        $user = User::factory()->create();

        Livewire::actingAs($administrator)
            ->test(UserIndex::class)
            ->call('delete', $user->uuid)
            ->assertDispatched(
                'toast-show',
                fn (string $name, array $params): bool => $params['slots']['heading'] === 'Utilisateur supprimé'
                    && $params['dataset']['variant'] === 'success'
            );

        $this->assertSoftDeleted('users', ['id' => $user->id]);
    }

    public function test_an_administrator_cannot_modify_their_own_account(): void
    {
        $administrator = $this->createAdministrator();

        $component = Livewire::actingAs($administrator)->test(UserIndex::class);

        $component->call('toggleStatus', $administrator->uuid)
            ->assertDispatched(
                'toast-show',
                fn (string $name, array $params): bool => $params['dataset']['variant'] === 'warning'
            );

        $component->call('delete', $administrator->uuid)
            ->assertDispatched(
                'toast-show',
                fn (string $name, array $params): bool => $params['dataset']['variant'] === 'warning'
            );

        $this->assertTrue($administrator->fresh()->isActive());
        $this->assertNotSoftDeleted('users', ['id' => $administrator->id]);
    }

    public function test_users_can_be_searched_by_name(): void
    {
        $administrator = $this->createAdministrator();

        User::factory()->create([
            'first_name' => 'Ada',
            'last_name' => 'Lovelace',
        ]);

        User::factory()->create([
            'first_name' => 'Grace',
            'last_name' => 'Hopper',
        ]);

        Livewire::actingAs($administrator)
            ->test(UserIndex::class)
            ->set('term', 'Lovelace')
            ->assertSee('Ada Lovelace')
            ->assertDontSee('Grace Hopper');
    }

    public function test_users_can_be_searched_by_email_and_phone(): void
    {
        $administrator = $this->createAdministrator();

        User::factory()->create([
            'first_name' => 'Ada',
            'last_name' => 'Lovelace',
            'email' => 'ada@example.com',
            'phone' => '+33123456789',
        ]);

        User::factory()->create([
            'first_name' => 'Grace',
            'last_name' => 'Hopper',
            'email' => 'grace@example.com',
            'phone' => '+33987654321',
        ]);

        Livewire::actingAs($administrator)
            ->test(UserIndex::class)
            ->set('term', 'ada@example')
            ->assertSee('Ada Lovelace')
            ->assertDontSee('Grace Hopper')
            ->set('term', '+33987654321')
            ->assertSee('Grace Hopper')
            ->assertDontSee('Ada Lovelace');
    }

    public function test_users_can_be_filtered_by_role(): void
    {
        $administrator = $this->createAdministrator();

        $adeRole = Role::firstOrCreate(['name' => UserRole::ADE->value]);

        $adeUser = User::factory()->create([
            'first_name' => 'Ada',
            'last_name' => 'Lovelace',
            'role_id' => $adeRole->id,
        ]);

        User::factory()->create([
            'first_name' => 'Grace',
            'last_name' => 'Hopper',
        ]);

        Livewire::actingAs($administrator)
            ->test(UserIndex::class)
            ->set('roleId', $adeUser->role_id)
            ->assertSee('Ada Lovelace')
            ->assertDontSee('Grace Hopper');
    }

    public function test_users_can_be_filtered_by_status(): void
    {
        $administrator = $this->createAdministrator();

        User::factory()->create(['first_name' => 'Ada', 'last_name' => 'Lovelace']);
        User::factory()->blocked()->create(['first_name' => 'Grace', 'last_name' => 'Hopper']);

        Livewire::actingAs($administrator)
            ->test(UserIndex::class)
            ->set('isActive', true)
            ->assertSee('Ada Lovelace')
            ->assertDontSee('Grace Hopper')
            ->set('isActive', false)
            ->assertSee('Grace Hopper')
            ->assertDontSee('Ada Lovelace');
    }

    public function test_filters_can_be_reset(): void
    {
        $administrator = $this->createAdministrator();

        User::factory()->create(['first_name' => 'Ada', 'last_name' => 'Lovelace']);
        User::factory()->create(['first_name' => 'Grace', 'last_name' => 'Hopper']);

        Livewire::actingAs($administrator)
            ->test(UserIndex::class)
            ->set('term', 'Lovelace')
            ->assertDontSee('Grace Hopper')
            ->call('resetFilters')
            ->assertSet('term', '')
            ->assertSee('Grace Hopper')
            ->assertSee('Ada Lovelace');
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

    private function createAdministrator(): User
    {
        $role = Role::firstOrCreate(['name' => UserRole::ADMIN->value]);

        foreach ([
            RolePermission::USERS_VIEW,
            RolePermission::USERS_VIEW_ALL,
            RolePermission::USERS_BLOCK,
            RolePermission::USERS_UNBLOCK,
            RolePermission::USERS_DELETE,
        ] as $permission) {
            $role->permissions()->syncWithoutDetaching([
                Permission::firstOrCreate(['name' => $permission->value])->id,
            ]);
        }

        app(RolePermissionCacheService::class)->forget($role);

        return User::factory()->admin()->create();
    }
}
