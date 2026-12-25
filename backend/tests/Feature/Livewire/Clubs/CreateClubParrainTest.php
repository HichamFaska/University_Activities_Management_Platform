<?php

namespace Tests\Feature\Livewire\Clubs;

use App\Enums\RolePermission;
use App\Enums\UserRole;
use App\Livewire\Clubs\CreateClub;
use App\Models\Club;
use App\Models\Permission;
use App\Models\Role;
use App\Models\User;
use App\Services\Authorization\Role\RolePermissionCacheService;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class CreateClubParrainTest extends TestCase {

    use LazilyRefreshDatabase;

    protected function setUp(): void {
        parent::setUp();

        $this->withoutVite();
    }

    public function test_manager_can_create_a_club_with_a_parrain(): void
    {
        $manager = $this->userWithPermissions(
            RolePermission::CLUBS_VIEW,
            RolePermission::CLUBS_CREATE,
        );
        $parrain = $this->parrain();

        Livewire::actingAs($manager)
            ->test(CreateClub::class)
            ->assertSee('Rechercher une marraine ou un parrain')
            ->set('form.name', 'Nouveau Club')
            ->call('selectParrain', $parrain->id)
            ->assertSet('form.parrainId', $parrain->id)
            ->call('save')
            ->assertHasNoErrors();

        $club = Club::where('name', 'Nouveau Club')->firstOrFail();

        $this->assertDatabaseHas('clubs', [
            'id' => $club->id,
            'parrain_id' => $parrain->id,
        ]);
        $this->assertTrue($club->parrain->is($parrain));
        $this->assertTrue($parrain->club->is($club));
    }

    public function test_parrain_is_required_to_create_a_club(): void
    {
        $manager = $this->userWithPermissions(
            RolePermission::CLUBS_VIEW,
            RolePermission::CLUBS_CREATE,
        );

        Livewire::actingAs($manager)
            ->test(CreateClub::class)
            ->set('form.name', 'Club sans parrain')
            ->call('save')
            ->assertHasErrors(['form.parrainId' => 'required']);

        $this->assertDatabaseMissing('clubs', ['name' => 'Club sans parrain']);
    }

    public function test_parrain_can_only_be_assigned_to_one_club(): void
    {
        $manager = $this->userWithPermissions(
            RolePermission::CLUBS_VIEW,
            RolePermission::CLUBS_CREATE,
        );
        $parrain = $this->parrain();

        $this->makeClub([
            'name' => 'Premier Club',
            'parrain_id' => $parrain->id,
        ]);

        Livewire::actingAs($manager)
            ->test(CreateClub::class)
            ->set('form.name', 'Deuxième Club')
            ->call('selectParrain', $parrain->id)
            ->assertHasErrors('form.parrainId');

        Livewire::actingAs($manager)
            ->test(CreateClub::class)
            ->set('form.name', 'Deuxième Club')
            ->set('form.parrainId', $parrain->id)
            ->call('save')
            ->assertHasErrors('form.parrainId');

        $this->assertDatabaseMissing('clubs', ['name' => 'Deuxième Club']);
    }

    public function test_only_active_users_with_parrain_role_can_be_selected(): void
    {
        $manager = $this->userWithPermissions(
            RolePermission::CLUBS_VIEW,
            RolePermission::CLUBS_CREATE,
        );
        $regular = User::factory()->create();
        $inactiveParrain = $this->parrain(['is_active' => false]);

        Livewire::actingAs($manager)
            ->test(CreateClub::class)
            ->call('selectParrain', $regular->id)
            ->assertHasErrors('form.parrainId')
            ->call('selectParrain', $inactiveParrain->id)
            ->assertHasErrors('form.parrainId');
    }

    public function test_deleted_parrain_cannot_be_selected(): void
    {
        $manager = $this->userWithPermissions(
            RolePermission::CLUBS_VIEW,
            RolePermission::CLUBS_CREATE,
        );
        $parrain = $this->parrain();
        $parrain->delete();

        Livewire::actingAs($manager)
            ->test(CreateClub::class)
            ->call('selectParrain', $parrain->id)
            ->assertHasErrors('form.parrainId');
    }

    public function test_parrain_selection_can_be_cleared(): void
    {
        $manager = $this->userWithPermissions(
            RolePermission::CLUBS_VIEW,
            RolePermission::CLUBS_CREATE,
        );
        $parrain = $this->parrain();

        Livewire::actingAs($manager)
            ->test(CreateClub::class)
            ->call('selectParrain', $parrain->id)
            ->call('clearParrain')
            ->assertSet('form.parrainId', null)
            ->assertSet('selectedParrain', null);
    }

    private function parrain(array $attributes = []): User {
        $role = Role::firstOrCreate(['name' => UserRole::SPONSOR->value]);

        return User::factory()->create([
            ...$attributes,
            'role_id' => $role->id,
            'is_student' => false,
        ]);
    }

    private function userWithPermissions(RolePermission ...$permissions): User {
        $role = Role::create(['name' => 'Role '.uniqid()]);

        foreach ($permissions as $permission) {
            $model = Permission::firstOrCreate(['name' => $permission->value]);
            $role->permissions()->attach($model);
        }

        app(RolePermissionCacheService::class)->forget($role);

        return User::factory()->create(['role_id' => $role->id]);
    }
}
