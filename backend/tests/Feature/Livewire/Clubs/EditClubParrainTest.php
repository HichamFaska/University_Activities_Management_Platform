<?php

namespace Tests\Feature\Livewire\Clubs;

use App\Enums\RolePermission;
use App\Enums\UserRole;
use App\Livewire\Clubs\EditClubParrain;
use App\Models\Permission;
use App\Models\Role;
use App\Models\User;
use App\Services\Authorization\Role\RolePermissionCacheService;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class EditClubParrainTest extends TestCase {

    use LazilyRefreshDatabase;

    protected function setUp(): void {
        parent::setUp();

        $this->withoutVite();
    }

    public function test_manager_can_change_the_club_parrain(): void
    {
        $manager = $this->userWithPermissions(
            RolePermission::CLUBS_VIEW,
            RolePermission::CLUBS_UPDATE,
        );
        $currentParrain = $this->parrain();
        $newParrain = $this->parrain();
        $club = $this->makeClub([
            'name' => 'Football Club',
            'parrain_id' => $currentParrain->id,
        ]);

        Livewire::actingAs($manager)
            ->test(EditClubParrain::class, ['club' => $club])
            ->assertSet('selectedParrain.id', $currentParrain->id)
            ->call('selectParrain', $newParrain->id)
            ->call('saveParrain')
            ->assertHasNoErrors()
            ->assertDispatched('club-updated')
            ->assertSet('selectedParrain.id', $newParrain->id);

        $this->assertDatabaseHas('clubs', [
            'id' => $club->id,
            'parrain_id' => $newParrain->id,
        ]);
        $this->assertTrue($club->refresh()->parrain->is($newParrain));
    }

    public function test_saving_the_same_parrain_is_allowed(): void
    {
        $manager = $this->userWithPermissions(
            RolePermission::CLUBS_VIEW,
            RolePermission::CLUBS_UPDATE,
        );
        $parrain = $this->parrain();
        $club = $this->makeClub([
            'name' => 'Football Club',
            'parrain_id' => $parrain->id,
        ]);

        Livewire::actingAs($manager)
            ->test(EditClubParrain::class, ['club' => $club])
            ->call('saveParrain')
            ->assertHasNoErrors();

        $this->assertDatabaseHas('clubs', [
            'id' => $club->id,
            'parrain_id' => $parrain->id,
        ]);
    }

    public function test_parrain_already_assigned_to_another_club_cannot_be_selected(): void
    {
        $manager = $this->userWithPermissions(
            RolePermission::CLUBS_VIEW,
            RolePermission::CLUBS_UPDATE,
        );
        $currentParrain = $this->parrain();
        $otherClubParrain = $this->parrain();
        $club = $this->makeClub([
            'name' => 'Football Club',
            'parrain_id' => $currentParrain->id,
        ]);
        $this->makeClub([
            'name' => 'Basketball Club',
            'parrain_id' => $otherClubParrain->id,
        ]);

        Livewire::actingAs($manager)
            ->test(EditClubParrain::class, ['club' => $club])
            ->call('selectParrain', $otherClubParrain->id)
            ->assertHasErrors('parrainForm.parrainId');

        $this->assertDatabaseHas('clubs', [
            'id' => $club->id,
            'parrain_id' => $currentParrain->id,
        ]);
    }

    public function test_cleared_parrain_is_required(): void
    {
        $manager = $this->userWithPermissions(
            RolePermission::CLUBS_VIEW,
            RolePermission::CLUBS_UPDATE,
        );
        $parrain = $this->parrain();
        $club = $this->makeClub([
            'name' => 'Football Club',
            'parrain_id' => $parrain->id,
        ]);

        Livewire::actingAs($manager)
            ->test(EditClubParrain::class, ['club' => $club])
            ->call('clearParrain')
            ->call('saveParrain')
            ->assertHasErrors(['parrainForm.parrainId' => 'required']);

        $this->assertDatabaseHas('clubs', [
            'id' => $club->id,
            'parrain_id' => $parrain->id,
        ]);
    }

    public function test_only_active_users_with_parrain_role_can_be_selected(): void
    {
        $manager = $this->userWithPermissions(
            RolePermission::CLUBS_VIEW,
            RolePermission::CLUBS_UPDATE,
        );
        $club = $this->makeClub(['name' => 'Football Club']);
        $regular = User::factory()->create();
        $inactiveParrain = $this->parrain(['is_active' => false]);

        Livewire::actingAs($manager)
            ->test(EditClubParrain::class, ['club' => $club])
            ->call('selectParrain', $regular->id)
            ->assertHasErrors('parrainForm.parrainId')
            ->call('selectParrain', $inactiveParrain->id)
            ->assertHasErrors('parrainForm.parrainId');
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
