<?php

namespace Tests\Feature\Livewire\Clubs;

use App\Enums\RolePermission;
use App\Livewire\Clubs\DeleteClub;
use App\Livewire\Clubs\IndexClub;
use App\Models\Club;
use App\Models\Permission;
use App\Models\Role;
use App\Models\User;
use App\Services\Authorization\Role\RolePermissionCacheService;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class IndexClubTest extends TestCase
{
    use LazilyRefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
    }

    public function test_guests_are_redirected_to_login(): void
    {
        $this->get(route('clubs.index'))->assertRedirect(route('login'));
    }

    public function test_authenticated_users_can_see_the_clubs_page(): void
    {
        $user = $this->userWithPermissions(RolePermission::CLUBS_VIEW);

        $this->actingAs($user)
            ->get(route('clubs.index'))
            ->assertOk()
            ->assertSee('Clubs');
    }

    public function test_clubs_are_displayed_with_their_information(): void
    {
        $user = $this->userWithPermissions(RolePermission::CLUBS_VIEW);

        $club = $this->makeClub([
            'name' => 'Football Club',
            'acronym' => 'FC',
            'founded_at' => '2018-09-01',
        ]);

        Livewire::actingAs($user)
            ->test(IndexClub::class)
            ->assertSee('Football Club')
            ->assertSee('FC')
            ->assertSee('football-club')
            ->assertSee('01/09/2018');
    }

    public function test_clubs_can_be_searched(): void
    {
        $user = $this->userWithPermissions(RolePermission::CLUBS_VIEW);

        $this->makeClub(['name' => 'Football Club']);
        $this->makeClub(['name' => 'Basketball Club']);

        Livewire::actingAs($user)
            ->test(IndexClub::class)
            ->set('search', 'Football')
            ->assertSee('Football Club')
            ->assertDontSee('Basketball Club');
    }

    public function test_the_search_can_be_reset(): void
    {
        $user = $this->userWithPermissions(RolePermission::CLUBS_VIEW);

        $this->makeClub(['name' => 'Football Club']);
        $this->makeClub(['name' => 'Basketball Club']);

        Livewire::actingAs($user)
            ->test(IndexClub::class)
            ->set('search', 'Football')
            ->assertDontSee('Basketball Club')
            ->call('resetFilters')
            ->assertSet('search', '')
            ->assertSee('Football Club')
            ->assertSee('Basketball Club');
    }

    public function test_clubs_are_paginated_ten_per_page(): void
    {
        $user = $this->userWithPermissions(RolePermission::CLUBS_VIEW);

        foreach (range(1, 12) as $index) {
            $this->makeClub(['name' => 'Club '.$index]);
        }

        Livewire::actingAs($user)
            ->test(IndexClub::class)
            ->assertViewHas('clubs', function ($clubs): bool {
                return $clubs->count() === 10
                    && $clubs->total() === 12;
            });
    }

    public function test_the_list_refreshes_when_a_club_is_updated(): void
    {
        $user = $this->userWithPermissions(RolePermission::CLUBS_VIEW);

        Livewire::actingAs($user)
            ->test(IndexClub::class)
            ->dispatch('club-updated')
            ->assertOk();
    }

    public function test_a_club_can_be_deleted_from_the_list(): void
    {
        $user = $this->userWithPermissions(
            RolePermission::CLUBS_VIEW,
            RolePermission::CLUBS_DELETE,
        );

        $club = $this->makeClub(['name' => 'Football Club']);

        Livewire::actingAs($user)
            ->test(DeleteClub::class, ['club' => $club])
            ->call('delete')
            ->assertDispatched('club-updated');

        $this->assertDatabaseMissing('clubs', ['id' => $club->id]);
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
