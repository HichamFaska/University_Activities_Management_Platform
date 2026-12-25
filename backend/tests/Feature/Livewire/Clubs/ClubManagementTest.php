<?php

namespace Tests\Feature\Livewire\Clubs;

use App\Enums\MemberStatus;
use App\Enums\RolePermission;
use App\Enums\UserRole;
use App\Livewire\Clubs\CreateClub;
use App\Livewire\Clubs\DeleteClub;
use App\Livewire\Clubs\DeleteMember;
use App\Livewire\Clubs\EditClub;
use App\Livewire\Clubs\EditClubInformation;
use App\Models\Club;
use App\Models\Mandate;
use App\Models\Permission;
use App\Models\Position;
use App\Models\Role;
use App\Models\User;
use App\Services\Authorization\Position\PositionPermissionCacheService;
use App\Services\Authorization\Role\RolePermissionCacheService;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class ClubManagementTest extends TestCase {

    use LazilyRefreshDatabase;

    protected function setUp(): void {
        parent::setUp();

        $this->withoutVite();
    }

    public function test_guests_are_redirected_to_login(): void {
        $club = $this->makeClub(['name' => 'Football Club']);

        $this->get(route('clubs.index'))->assertRedirect(route('login'));
        $this->get(route('clubs.create'))->assertRedirect(route('login'));
        $this->get(route('clubs.show', $club))->assertRedirect(route('login'));
        $this->get(route('clubs.edit', $club))->assertRedirect(route('login'));
        $this->get(route('clubs.members', $club))->assertRedirect(route('login'));
        $this->get(route('clubs.office', $club))->assertRedirect(route('login'));
        $this->get(route('clubs.requests', $club))->assertRedirect(route('login'));
    }

    public function test_users_without_club_permissions_cannot_access_club_management(): void {
        $user = User::factory()->create();
        $club = $this->makeClub(['name' => 'Football Club']);

        $this->actingAs($user)->get(route('clubs.index'))->assertForbidden();
        $this->actingAs($user)->get(route('clubs.create'))->assertForbidden();
        $this->actingAs($user)->get(route('clubs.show', $club))->assertForbidden();
        $this->actingAs($user)->get(route('clubs.edit', $club))->assertForbidden();
        $this->actingAs($user)->get(route('clubs.members', $club))->assertForbidden();
        $this->actingAs($user)->get(route('clubs.office', $club))->assertForbidden();
        $this->actingAs($user)->get(route('clubs.requests', $club))->assertForbidden();
    }

    public function test_administrator_can_only_consult_clubs_and_members(): void {
        $administrator = $this->userWithPermissions(
            RolePermission::CLUBS_VIEW,
            RolePermission::MEMBERS_VIEW,
        );
        $club = $this->makeClub(['name' => 'Football Club']);

        $this->actingAs($administrator)
            ->get(route('clubs.index'))
            ->assertOk()
            ->assertDontSee('Créer un club');

        $this->actingAs($administrator)
            ->get(route('clubs.show', $club))
            ->assertOk()
            ->assertDontSee('Modifier le club');

        $this->actingAs($administrator)
            ->get(route('clubs.members', $club))
            ->assertOk()
            ->assertDontSee('Actions');

        $this->actingAs($administrator)->get(route('clubs.office', $club))->assertForbidden();

        $this->actingAs($administrator)->get(route('clubs.create'))->assertForbidden();
        $this->actingAs($administrator)->get(route('clubs.edit', $club))->assertForbidden();

        Livewire::actingAs($administrator)
            ->test(DeleteClub::class, ['club' => $club])
            ->call('delete')
            ->assertForbidden();

        $this->assertDatabaseHas('clubs', ['id' => $club->id]);
    }

    public function test_extracurricular_manager_can_create_update_and_delete_clubs(): void {
        $manager = $this->userWithPermissions(
            RolePermission::CLUBS_VIEW,
            RolePermission::CLUBS_CREATE,
            RolePermission::CLUBS_UPDATE,
            RolePermission::CLUBS_DELETE,
        );

        $this->actingAs($manager)->get(route('clubs.create'))->assertOk();

        $parrainRole = Role::firstOrCreate(['name' => UserRole::SPONSOR->value]);
        $parrain = User::factory()->create([
            'role_id' => $parrainRole->id,
            'is_student' => false,
        ]);

        Livewire::actingAs($manager)
            ->test(CreateClub::class)
            ->set('form.name', 'Nouveau Club')
            ->call('selectParrain', $parrain->id)
            ->call('save')
            ->assertHasNoErrors();

        $club = Club::where('name', 'Nouveau Club')->firstOrFail();

        Livewire::actingAs($manager)
            ->test(EditClub::class, ['club' => $club])
            ->assertOk();

        Livewire::actingAs($manager)
            ->test(EditClubInformation::class, ['club' => $club])
            ->set('informationForm.name', 'Club Modifié')
            ->call('saveInformation')
            ->assertHasNoErrors();

        $this->assertSame('Club Modifié', $club->refresh()->name);

        Livewire::actingAs($manager)
            ->test(DeleteClub::class, ['club' => $club])
            ->call('delete')
            ->assertDispatched('club-updated');

        $this->assertDatabaseMissing('clubs', ['id' => $club->id]);
    }

    public function test_president_can_only_update_his_club_and_not_create_or_delete(): void {
        $football = $this->makeClub(['name' => 'Football Club']);
        $basketball = $this->makeClub(['name' => 'Basketball Club']);
        $president = $this->createPresident($football);

        $this->actingAs($president)->get(route('clubs.edit', $football))->assertOk();
        $this->actingAs($president)->get(route('clubs.edit', $basketball))->assertForbidden();
        $this->actingAs($president)->get(route('clubs.create'))->assertForbidden();

        $this->actingAs($president)
            ->get(route('clubs.members', $football))
            ->assertOk()
            ->assertSee('Actions');

        Livewire::actingAs($president)
            ->test(EditClubInformation::class, ['club' => $football])
            ->set('informationForm.name', 'Football Club Modifié')
            ->call('saveInformation')
            ->assertHasNoErrors();

        $this->assertSame('Football Club Modifié', $football->refresh()->name);

        Livewire::actingAs($president)
            ->test(DeleteClub::class, ['club' => $football])
            ->call('delete')
            ->assertForbidden();

        $this->assertDatabaseHas('clubs', ['id' => $football->id]);
    }

    public function test_president_can_remove_members_only_from_his_club(): void {
        $football = $this->makeClub(['name' => 'Football Club']);
        $basketball = $this->makeClub(['name' => 'Basketball Club']);
        $president = $this->createPresident($football);

        $footballMember = User::factory()->create();
        $basketballMember = User::factory()->create();

        $football->users()->attach($footballMember->id, [
            'join_at' => today()->toDateString(),
            'status' => MemberStatus::ACTIVE->value,
        ]);
        $basketball->users()->attach($basketballMember->id, [
            'join_at' => today()->toDateString(),
            'status' => MemberStatus::ACTIVE->value,
        ]);

        Livewire::actingAs($president)
            ->test(DeleteMember::class, ['club' => $football, 'user' => $footballMember])
            ->call('delete')
            ->assertDispatched('member-deleted');

        $this->assertDatabaseMissing('club_user', [
            'club_id' => $football->id,
            'user_id' => $footballMember->id,
        ]);

        Livewire::actingAs($president)
            ->test(DeleteMember::class, ['club' => $basketball, 'user' => $basketballMember])
            ->call('delete')
            ->assertForbidden();

        $this->assertDatabaseHas('club_user', [
            'club_id' => $basketball->id,
            'user_id' => $basketballMember->id,
        ]);
    }

    public function test_member_without_delete_permission_cannot_remove_members(): void {
        $administrator = $this->userWithPermissions(
            RolePermission::CLUBS_VIEW,
            RolePermission::MEMBERS_VIEW,
        );
        $club = $this->makeClub(['name' => 'Football Club']);
        $member = User::factory()->create();

        $club->users()->attach($member->id, [
            'join_at' => today()->toDateString(),
            'status' => MemberStatus::ACTIVE->value,
        ]);

        Livewire::actingAs($administrator)
            ->test(DeleteMember::class, ['club' => $club, 'user' => $member])
            ->call('delete')
            ->assertForbidden();

        $this->assertDatabaseHas('club_user', [
            'club_id' => $club->id,
            'user_id' => $member->id,
        ]);
    }

    public function test_member_with_an_active_mandate_cannot_be_removed(): void
    {
        $football = $this->makeClub(['name' => 'Football Club']);
        $president = $this->createPresident($football);
        $member = $this->attachActiveMember($football);
        $mandate = $this->createMandate(
            $football,
            $member,
            today()->subMonth(),
            today()->addMonth(),
        );

        Livewire::actingAs($president)
            ->test(DeleteMember::class, ['club' => $football, 'user' => $member])
            ->call('delete')
            ->assertNotDispatched('member-deleted')
            ->assertDispatched('toast-show', fn (string $name, array $params): bool => $params['slots']['heading'] === 'Suppression impossible'
                && $params['slots']['text'] === 'Ce membre a un mandat en cours ou à venir. Supprimez ou modifiez d’abord son mandat.'
                && $params['dataset']['variant'] === 'warning');

        $this->assertDatabaseHas('club_user', [
            'club_id' => $football->id,
            'user_id' => $member->id,
        ]);
        $this->assertDatabaseHas('mandates', ['id' => $mandate->id]);
    }

    public function test_member_with_an_upcoming_mandate_cannot_be_removed(): void
    {
        $football = $this->makeClub(['name' => 'Football Club']);
        $president = $this->createPresident($football);
        $member = $this->attachActiveMember($football);
        $mandate = $this->createMandate(
            $football,
            $member,
            today()->addWeek(),
            today()->addMonth(),
        );

        Livewire::actingAs($president)
            ->test(DeleteMember::class, ['club' => $football, 'user' => $member])
            ->call('delete')
            ->assertNotDispatched('member-deleted');

        $this->assertDatabaseHas('club_user', [
            'club_id' => $football->id,
            'user_id' => $member->id,
        ]);
        $this->assertDatabaseHas('mandates', ['id' => $mandate->id]);
    }

    public function test_member_with_only_expired_mandates_can_be_removed_and_history_is_kept(): void
    {
        $football = $this->makeClub(['name' => 'Football Club']);
        $president = $this->createPresident($football);
        $member = $this->attachActiveMember($football);
        $mandate = $this->createMandate(
            $football,
            $member,
            today()->subYear(),
            today()->subDay(),
        );

        Livewire::actingAs($president)
            ->test(DeleteMember::class, ['club' => $football, 'user' => $member])
            ->call('delete')
            ->assertDispatched('member-deleted');

        $this->assertDatabaseMissing('club_user', [
            'club_id' => $football->id,
            'user_id' => $member->id,
        ]);
        $this->assertDatabaseHas('mandates', ['id' => $mandate->id]);
    }

    public function test_unfinished_mandate_in_another_club_does_not_block_removal(): void
    {
        $football = $this->makeClub(['name' => 'Football Club']);
        $basketball = $this->makeClub(['name' => 'Basketball Club']);
        $president = $this->createPresident($football);
        $member = $this->attachActiveMember($football);
        $this->attachActiveMember($basketball, $member);
        $this->createMandate(
            $basketball,
            $member,
            today()->subMonth(),
            today()->addMonth(),
        );

        Livewire::actingAs($president)
            ->test(DeleteMember::class, ['club' => $football, 'user' => $member])
            ->call('delete')
            ->assertDispatched('member-deleted');

        $this->assertDatabaseMissing('club_user', [
            'club_id' => $football->id,
            'user_id' => $member->id,
        ]);
        $this->assertDatabaseHas('club_user', [
            'club_id' => $basketball->id,
            'user_id' => $member->id,
        ]);
    }

    private function attachActiveMember(Club $club, ?User $user = null): User
    {
        $user ??= User::factory()->create();

        $club->users()->attach($user->id, [
            'join_at' => today()->toDateString(),
            'status' => MemberStatus::ACTIVE->value,
        ]);

        return $user;
    }

    private function createMandate(Club $club, User $user, mixed $startAt, mixed $endAt): Mandate
    {
        $position = Position::firstOrCreate(['name' => 'Secrétaire']);

        return Mandate::create([
            'user_id' => $user->id,
            'club_id' => $club->id,
            'position_id' => $position->id,
            'start_at' => $startAt->toDateString(),
            'end_at' => $endAt->toDateString(),
        ]);
    }

    private function createPresident(Club $club): User {
        $position = Position::firstOrCreate(['name' => 'Président']);

        foreach ([
            RolePermission::CLUBS_VIEW,
            RolePermission::CLUBS_UPDATE,
            RolePermission::MEMBERS_VIEW,
            RolePermission::MEMBERS_CREATE,
            RolePermission::MEMBERS_UPDATE,
            RolePermission::MEMBERS_DELETE,
        ] as $permission) {
            $model = Permission::firstOrCreate(['name' => $permission->value]);
            $position->permissions()->syncWithoutDetaching($model->id);
        }

        app(PositionPermissionCacheService::class)->forget($position);

        $user = User::factory()->create();

        $club->users()->attach($user->id, [
            'join_at' => today()->subMonth()->toDateString(),
            'status' => MemberStatus::ACTIVE->value,
        ]);

        Mandate::create([
            'user_id' => $user->id,
            'club_id' => $club->id,
            'position_id' => $position->id,
            'start_at' => today()->subMonth()->toDateString(),
            'end_at' => today()->addYear()->toDateString(),
        ]);

        return $user;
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
