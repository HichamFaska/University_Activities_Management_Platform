<?php

namespace Tests\Feature\Livewire\Clubs;

use App\Enums\MemberStatus;
use App\Enums\RolePermission;
use App\Livewire\Clubs\ChangeMemberStatus;
use App\Livewire\Clubs\DeleteMember;
use App\Livewire\Clubs\ClubMembers;
use App\Livewire\Clubs\IndexClub;
use App\Livewire\Clubs\MembershipActions;
use App\Livewire\Clubs\RequestMembership;
use App\Livewire\Clubs\ShowClub;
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

class MembershipTest extends TestCase {

    use LazilyRefreshDatabase;

    protected function setUp(): void {
        parent::setUp();

        $this->withoutVite();
    }

    public function test_a_user_can_request_to_join_a_club(): void
    {
        $club = $this->makeClub(['name' => 'Football Club']);
        $user = $this->userWithPermissions(RolePermission::MEMBERSHIPS_REQUEST);

        Livewire::actingAs($user)
            ->test(RequestMembership::class, ['club' => $club])
            ->assertSee('Adhérer')
            ->call('request')
            ->assertDispatched('membership-requested')
            ->assertSee('Demande en attente')
            ->assertDontSee('Adhérer');

        $this->assertDatabaseHas('club_user', [
            'club_id' => $club->id,
            'user_id' => $user->id,
            'status' => MemberStatus::PENDING->value,
            'join_at' => null,
            'left_at' => null,
        ]);
    }

    public function test_a_user_without_permission_cannot_request_to_join(): void
    {
        $club = $this->makeClub(['name' => 'Football Club']);
        $user = $this->userWithPermissions(RolePermission::CLUBS_VIEW);

        Livewire::actingAs($user)
            ->test(RequestMembership::class, ['club' => $club])
            ->assertDontSee('Adhérer')
            ->call('request')
            ->assertForbidden();

        $this->assertDatabaseMissing('club_user', [
            'club_id' => $club->id,
            'user_id' => $user->id,
        ]);
    }

    public function test_a_user_cannot_request_to_join_twice_or_if_already_member(): void
    {
        $club = $this->makeClub(['name' => 'Football Club']);
        $user = $this->userWithPermissions(RolePermission::MEMBERSHIPS_REQUEST);

        $club->users()->attach($user->id, [
            'join_at' => null,
            'status' => MemberStatus::PENDING->value,
        ]);

        Livewire::actingAs($user)
            ->test(RequestMembership::class, ['club' => $club])
            ->assertSee('Demande en attente')
            ->assertDontSee('Adhérer')
            ->call('request')
            ->assertForbidden();

        $club->users()->updateExistingPivot($user->id, [
            'join_at' => today()->toDateString(),
            'status' => MemberStatus::ACTIVE->value,
        ]);

        Livewire::actingAs($user)
            ->test(RequestMembership::class, ['club' => $club])
            ->assertSee('Membre')
            ->assertDontSee('Adhérer')
            ->call('request')
            ->assertForbidden();
    }

    public function test_an_active_member_cannot_request_to_join_again(): void
    {
        $club = $this->makeClub(['name' => 'Football Club']);
        $user = $this->userWithPermissions(RolePermission::MEMBERSHIPS_REQUEST);

        $club->users()->attach($user->id, [
            'join_at' => today()->toDateString(),
            'status' => MemberStatus::ACTIVE->value,
        ]);

        Livewire::actingAs($user)
            ->test(RequestMembership::class, ['club' => $club])
            ->assertSee('Membre')
            ->call('request')
            ->assertForbidden();
    }

    public function test_president_can_approve_pending_requests_only_for_his_club(): void
    {
        $football = $this->makeClub(['name' => 'Football Club']);
        $basketball = $this->makeClub(['name' => 'Basketball Club']);
        $president = $this->createPresident($football);

        $applicant = User::factory()->create();

        foreach ([$football, $basketball] as $club) {
            $club->users()->attach($applicant->id, [
                'join_at' => null,
                'status' => MemberStatus::PENDING->value,
            ]);
        }

        Livewire::actingAs($president)
            ->test(MembershipActions::class, ['club' => $football, 'user' => $applicant])
            ->call('approve')
            ->assertDispatched('membership-updated');

        $this->assertDatabaseHas('club_user', [
            'club_id' => $football->id,
            'user_id' => $applicant->id,
            'status' => MemberStatus::ACTIVE->value,
            'join_at' => today()->toDateString(),
        ]);

        Livewire::actingAs($president)
            ->test(MembershipActions::class, ['club' => $basketball, 'user' => $applicant])
            ->call('approve')
            ->assertForbidden();

        $this->assertDatabaseHas('club_user', [
            'club_id' => $basketball->id,
            'user_id' => $applicant->id,
            'status' => MemberStatus::PENDING->value,
        ]);
    }

    public function test_president_can_reject_pending_requests_only_for_his_club(): void
    {
        $football = $this->makeClub(['name' => 'Football Club']);
        $basketball = $this->makeClub(['name' => 'Basketball Club']);
        $president = $this->createPresident($football);

        $applicant = User::factory()->create();

        foreach ([$football, $basketball] as $club) {
            $club->users()->attach($applicant->id, [
                'join_at' => null,
                'status' => MemberStatus::PENDING->value,
            ]);
        }

        Livewire::actingAs($president)
            ->test(MembershipActions::class, ['club' => $football, 'user' => $applicant])
            ->call('reject')
            ->assertDispatched('membership-updated');

        $this->assertDatabaseMissing('club_user', [
            'club_id' => $football->id,
            'user_id' => $applicant->id,
        ]);

        Livewire::actingAs($president)
            ->test(MembershipActions::class, ['club' => $basketball, 'user' => $applicant])
            ->call('reject')
            ->assertForbidden();

        $this->assertDatabaseHas('club_user', [
            'club_id' => $basketball->id,
            'user_id' => $applicant->id,
            'status' => MemberStatus::PENDING->value,
        ]);
    }

    public function test_administrator_cannot_process_membership_requests(): void
    {
        $club = $this->makeClub(['name' => 'Football Club']);
        $applicant = User::factory()->create();
        $administrator = $this->userWithPermissions(
            RolePermission::CLUBS_VIEW,
            RolePermission::MEMBERS_VIEW,
        );

        $club->users()->attach($applicant->id, [
            'join_at' => null,
            'status' => MemberStatus::PENDING->value,
        ]);

        Livewire::actingAs($administrator)
            ->test(MembershipActions::class, ['club' => $club, 'user' => $applicant])
            ->call('approve')
            ->assertForbidden();

        Livewire::actingAs($administrator)
            ->test(MembershipActions::class, ['club' => $club, 'user' => $applicant])
            ->call('reject')
            ->assertForbidden();

        $this->assertDatabaseHas('club_user', [
            'club_id' => $club->id,
            'user_id' => $applicant->id,
            'status' => MemberStatus::PENDING->value,
        ]);
    }

    public function test_extracurricular_manager_can_process_requests_for_any_club(): void
    {
        $football = $this->makeClub(['name' => 'Football Club']);
        $basketball = $this->makeClub(['name' => 'Basketball Club']);
        $manager = $this->userWithPermissions(
            RolePermission::CLUBS_VIEW,
            RolePermission::MEMBERS_VIEW,
            RolePermission::MEMBERS_UPDATE,
        );

        $approved = User::factory()->create();
        $rejected = User::factory()->create();

        $football->users()->attach($approved->id, [
            'join_at' => null,
            'status' => MemberStatus::PENDING->value,
        ]);
        $basketball->users()->attach($rejected->id, [
            'join_at' => null,
            'status' => MemberStatus::PENDING->value,
        ]);

        Livewire::actingAs($manager)
            ->test(MembershipActions::class, ['club' => $football, 'user' => $approved])
            ->call('approve')
            ->assertDispatched('membership-updated');

        Livewire::actingAs($manager)
            ->test(MembershipActions::class, ['club' => $basketball, 'user' => $rejected])
            ->call('reject')
            ->assertDispatched('membership-updated');

        $this->assertDatabaseHas('club_user', [
            'club_id' => $football->id,
            'user_id' => $approved->id,
            'status' => MemberStatus::ACTIVE->value,
        ]);
        $this->assertDatabaseMissing('club_user', [
            'club_id' => $basketball->id,
            'user_id' => $rejected->id,
        ]);
    }

    public function test_requests_page_lists_only_pending_requests_and_members_page_excludes_them(): void
    {
        $club = $this->makeClub(['name' => 'Football Club']);
        $president = $this->createPresident($club);

        $pending = User::factory()->create(['first_name' => 'En', 'last_name' => 'Attente']);
        $active = User::factory()->create(['first_name' => 'Membre', 'last_name' => 'Actif']);

        $club->users()->attach($pending->id, [
            'join_at' => null,
            'status' => MemberStatus::PENDING->value,
        ]);
        $club->users()->attach($active->id, [
            'join_at' => today()->toDateString(),
            'status' => MemberStatus::ACTIVE->value,
        ]);

        $this->actingAs($president)
            ->get(route('clubs.requests', $club))
            ->assertOk()
            ->assertSee('En Attente')
            ->assertDontSee('Membre Actif')
            ->assertSee('Refuser la demande');

        Livewire::actingAs($president)
            ->test(ClubMembers::class, ['club' => $club])
            ->assertSee('Membre Actif')
            ->assertDontSee('En Attente')
            ->assertViewHas('members', fn ($members) => $members->total() === 2);
    }

    public function test_requests_page_is_read_only_for_administrator(): void
    {
        $club = $this->makeClub(['name' => 'Football Club']);
        $administrator = $this->userWithPermissions(
            RolePermission::CLUBS_VIEW,
            RolePermission::MEMBERS_VIEW,
            RolePermission::MEMBERSHIPS_VIEW,
        );
        $applicant = User::factory()->create(['first_name' => 'En', 'last_name' => 'Attente']);

        $club->users()->attach($applicant->id, [
            'join_at' => null,
            'status' => MemberStatus::PENDING->value,
        ]);

        $this->actingAs($administrator)
            ->get(route('clubs.requests', $club))
            ->assertOk()
            ->assertSee('En Attente')
            ->assertDontSee('Refuser la demande');
    }

    public function test_requests_page_requires_the_memberships_view_permission(): void
    {
        $club = $this->makeClub(['name' => 'Football Club']);
        $memberViewer = $this->userWithPermissions(
            RolePermission::CLUBS_VIEW,
            RolePermission::MEMBERS_VIEW,
        );

        $this->actingAs($memberViewer)
            ->get(route('clubs.show', $club))
            ->assertOk()
            ->assertDontSee(route('clubs.requests', $club));

        $this->actingAs($memberViewer)
            ->get(route('clubs.requests', $club))
            ->assertForbidden();
    }

    public function test_club_member_counts_exclude_pending_requests(): void
    {
        $club = $this->makeClub(['name' => 'Football Club']);
        $administrator = $this->userWithPermissions(
            RolePermission::CLUBS_VIEW,
            RolePermission::MEMBERS_VIEW,
        );
        $pending = User::factory()->create();
        $active = User::factory()->create();

        foreach ([$pending, $active] as $user) {
            $club->users()->attach($user->id, [
                'join_at' => today()->toDateString(),
                'status' => $user->is($pending)
                    ? MemberStatus::PENDING->value
                    : MemberStatus::ACTIVE->value,
            ]);
        }

        $show = Livewire::actingAs($administrator)
            ->test(ShowClub::class, ['club' => $club]);

        $this->assertSame(1, $show->get('club')->users_count);

        Livewire::actingAs($administrator)
            ->test(IndexClub::class)
            ->assertViewHas('clubs', fn ($clubs) => $clubs->first()->users_count === 1);
    }

    public function test_request_membership_shows_a_confirmation_modal(): void
    {
        $club = $this->makeClub(['name' => 'Football Club']);
        $user = $this->userWithPermissions(RolePermission::MEMBERSHIPS_REQUEST);

        Livewire::actingAs($user)
            ->test(RequestMembership::class, ['club' => $club])
            ->assertSee('Demander à adhérer')
            ->assertSee('Envoyer la demande');
    }

    public function test_president_can_change_a_member_status(): void
    {
        $club = $this->makeClub(['name' => 'Football Club']);
        $president = $this->createPresident($club);
        $member = User::factory()->create();

        $club->users()->attach($member->id, [
            'join_at' => today()->toDateString(),
            'status' => MemberStatus::ACTIVE->value,
        ]);

        Livewire::actingAs($president)
            ->test(ChangeMemberStatus::class, ['club' => $club, 'user' => $member])
            ->assertSet('status', MemberStatus::ACTIVE->value)
            ->assertSee('Modifier le statut')
            ->set('status', MemberStatus::SUSPENDED->value)
            ->call('updateStatus')
            ->assertHasNoErrors()
            ->assertDispatched('membership-updated');

        $this->assertDatabaseHas('club_user', [
            'club_id' => $club->id,
            'user_id' => $member->id,
            'status' => MemberStatus::SUSPENDED->value,
        ]);
    }

    public function test_user_without_update_permission_cannot_change_a_member_status(): void
    {
        $club = $this->makeClub(['name' => 'Football Club']);
        $viewer = $this->userWithPermissions(
            RolePermission::CLUBS_VIEW,
            RolePermission::MEMBERS_VIEW,
        );
        $member = User::factory()->create();

        $club->users()->attach($member->id, [
            'join_at' => today()->toDateString(),
            'status' => MemberStatus::ACTIVE->value,
        ]);

        Livewire::actingAs($viewer)
            ->test(ChangeMemberStatus::class, ['club' => $club, 'user' => $member])
            ->assertDontSee('Modifier le statut')
            ->set('status', MemberStatus::SUSPENDED->value)
            ->call('updateStatus')
            ->assertForbidden();

        $this->assertDatabaseHas('club_user', [
            'club_id' => $club->id,
            'user_id' => $member->id,
            'status' => MemberStatus::ACTIVE->value,
        ]);
    }

    public function test_president_cannot_change_or_remove_own_membership(): void
    {
        $club = $this->makeClub(['name' => 'Football Club']);
        $president = $this->createPresident($club);

        Livewire::actingAs($president)
            ->test(ClubMembers::class, ['club' => $club])
            ->assertSee('Vous');

        Livewire::actingAs($president)
            ->test(ChangeMemberStatus::class, ['club' => $club, 'user' => $president])
            ->assertDontSee('Modifier le statut')
            ->set('status', MemberStatus::SUSPENDED->value)
            ->call('updateStatus')
            ->assertForbidden();

        Livewire::actingAs($president)
            ->test(DeleteMember::class, ['club' => $club, 'user' => $president])
            ->assertDontSee('Retirer le membre')
            ->call('delete')
            ->assertForbidden();

        $this->assertDatabaseHas('club_user', [
            'club_id' => $club->id,
            'user_id' => $president->id,
            'status' => MemberStatus::ACTIVE->value,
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
            RolePermission::MEMBERSHIPS_VIEW,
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
