<?php

namespace Tests\Feature\Livewire\Clubs;

use App\Enums\MemberStatus;
use App\Enums\RolePermission;
use App\Livewire\Clubs\AddOfficeMember;
use App\Livewire\Clubs\ClubOfficeMember;
use App\Livewire\Clubs\DeleteMandate;
use App\Livewire\Clubs\EditMandate;
use App\Models\Club;
use App\Models\Mandate;
use App\Models\Permission;
use App\Models\Position;
use App\Models\Role;
use App\Models\User;
use App\Services\Authorization\PermissionService;
use App\Services\Authorization\Position\PositionPermissionCacheService;
use App\Services\Authorization\Role\RolePermissionCacheService;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class OfficeMemberTest extends TestCase
{
    use LazilyRefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
    }

    public function test_manager_can_add_an_active_member_to_the_office(): void
    {
        $club = $this->makeClub(['name' => 'Football Club']);
        $manager = $this->manager();
        $member = $this->activeMember($club);
        $position = $this->position('Président');

        Livewire::actingAs($manager)
            ->test(AddOfficeMember::class, ['club' => $club])
            ->set('form.userId', $member->id)
            ->set('form.positionId', $position->id)
            ->set('form.start_at', today()->subMonth()->toDateString())
            ->set('form.end_at', today()->addYear()->toDateString())
            ->call('save')
            ->assertHasNoErrors()
            ->assertDispatched('office-member-added');

        $mandate = Mandate::query()->sole();

        $this->assertTrue($mandate->user->is($member));
        $this->assertTrue($mandate->club->is($club));
        $this->assertTrue($mandate->position->is($position));
        $this->assertSame(today()->subMonth()->toDateString(), $mandate->start_at->toDateString());
        $this->assertSame(today()->addYear()->toDateString(), $mandate->end_at->toDateString());

        Livewire::actingAs($manager)
            ->test(ClubOfficeMember::class, ['club' => $club])
            ->assertSee($member->full_name)
            ->assertSee('Président');
    }

    public function test_a_user_without_the_create_mandate_permission_cannot_add_an_office_member(): void
    {
        $club = $this->makeClub(['name' => 'Football Club']);
        $member = $this->activeMember($club);
        $position = $this->position('Président');
        $viewer = $this->userWithPermissions(
            RolePermission::CLUBS_VIEW,
            RolePermission::MEMBERS_VIEW,
            RolePermission::MANDATES_VIEW,
        );

        Livewire::actingAs($viewer)
            ->test(AddOfficeMember::class, ['club' => $club])
            ->assertForbidden();

        $this->assertSame(0, Mandate::count());
    }

    public function test_only_active_members_of_the_club_can_be_added(): void
    {
        $club = $this->makeClub(['name' => 'Football Club']);
        $otherClub = $this->makeClub(['name' => 'Basketball Club']);
        $manager = $this->manager();
        $position = $this->position('Président');

        $pending = User::factory()->create();
        $club->users()->attach($pending->id, [
            'join_at' => null,
            'status' => MemberStatus::PENDING->value,
        ]);

        $outsider = $this->activeMember($otherClub);

        foreach ([$pending, $outsider] as $user) {
            Livewire::actingAs($manager)
                ->test(AddOfficeMember::class, ['club' => $club])
                ->set('form.userId', $user->id)
                ->set('form.positionId', $position->id)
                ->set('form.start_at', today()->toDateString())
                ->set('form.end_at', today()->addYear()->toDateString())
                ->call('save')
                ->assertHasErrors('form.userId');
        }

        $this->assertSame(0, Mandate::count());
    }

    public function test_a_member_cannot_have_two_active_mandates_even_in_another_club(): void
    {
        $football = $this->makeClub(['name' => 'Football Club']);
        $basketball = $this->makeClub(['name' => 'Basketball Club']);
        $manager = $this->manager();
        $ali = $this->activeMember($football);
        $basketball->users()->attach($ali->id, [
            'join_at' => today()->toDateString(),
            'status' => MemberStatus::ACTIVE->value,
        ]);

        $president = $this->position('Président');
        $treasurer = $this->position('Trésorier');

        $this->createMandate($football, $ali, $president, today()->subMonth(), today()->addYear());

        Livewire::actingAs($manager)
            ->test(AddOfficeMember::class, ['club' => $basketball])
            ->set('form.userId', $ali->id)
            ->set('form.positionId', $treasurer->id)
            ->set('form.start_at', today()->toDateString())
            ->set('form.end_at', today()->addYear()->toDateString())
            ->call('save')
            ->assertHasErrors('form.userId');

        $this->assertSame(1, Mandate::count());
    }

    public function test_an_expired_mandate_does_not_block_a_new_mandate(): void
    {
        $club = $this->makeClub(['name' => 'Football Club']);
        $manager = $this->manager();
        $ali = $this->activeMember($club);
        $president = $this->position('Président');
        $secretary = $this->position('Secrétaire');

        $this->createMandate($club, $ali, $president, today()->subYear(), today()->subDay());

        Livewire::actingAs($manager)
            ->test(AddOfficeMember::class, ['club' => $club])
            ->set('form.userId', $ali->id)
            ->set('form.positionId', $secretary->id)
            ->set('form.start_at', today()->toDateString())
            ->set('form.end_at', today()->addYear()->toDateString())
            ->call('save')
            ->assertHasNoErrors();

        $active = Mandate::query()->active(today())->sole();

        $this->assertTrue($active->user->is($ali));
        $this->assertTrue($active->position->is($secretary));
        $this->assertSame(2, Mandate::count());
    }

    public function test_a_position_can_only_have_one_active_holder_per_club(): void
    {
        $football = $this->makeClub(['name' => 'Football Club']);
        $basketball = $this->makeClub(['name' => 'Basketball Club']);
        $manager = $this->manager();
        $ali = $this->activeMember($football);
        $sara = $this->activeMember($football);
        $basketball->users()->attach($sara->id, [
            'join_at' => today()->toDateString(),
            'status' => MemberStatus::ACTIVE->value,
        ]);

        $president = $this->position('Président');
        $secretary = $this->position('Secrétaire');

        $this->createMandate($football, $ali, $president, today()->subMonth(), today()->addYear());

        Livewire::actingAs($manager)
            ->test(AddOfficeMember::class, ['club' => $football])
            ->set('form.userId', $sara->id)
            ->set('form.positionId', $president->id)
            ->set('form.start_at', today()->toDateString())
            ->set('form.end_at', today()->addYear()->toDateString())
            ->call('save')
            ->assertHasErrors('form.positionId');

        $this->assertSame(1, Mandate::count());

        Livewire::actingAs($manager)
            ->test(AddOfficeMember::class, ['club' => $football])
            ->set('form.userId', $sara->id)
            ->set('form.positionId', $secretary->id)
            ->set('form.start_at', today()->toDateString())
            ->set('form.end_at', today()->addYear()->toDateString())
            ->call('save')
            ->assertHasNoErrors();

        $this->assertSame(2, Mandate::count());

        $karim = $this->activeMember($basketball);

        Livewire::actingAs($manager)
            ->test(AddOfficeMember::class, ['club' => $basketball])
            ->set('form.userId', $karim->id)
            ->set('form.positionId', $president->id)
            ->set('form.start_at', today()->toDateString())
            ->set('form.end_at', today()->addYear()->toDateString())
            ->call('save')
            ->assertHasNoErrors();

        $this->assertSame(3, Mandate::count());
    }

    public function test_dates_are_required_and_must_be_coherent(): void
    {
        $club = $this->makeClub(['name' => 'Football Club']);
        $manager = $this->manager();
        $member = $this->activeMember($club);
        $position = $this->position('Président');

        $invalidCases = [
            ['start_at' => today()->addDay()->toDateString(), 'end_at' => today()->addYear()->toDateString(), 'error' => 'form.start_at'],
            ['start_at' => today()->subDays(10)->toDateString(), 'end_at' => today()->subDays(5)->toDateString(), 'error' => 'form.end_at'],
            ['start_at' => today()->subDays(10)->toDateString(), 'end_at' => today()->subDays(15)->toDateString(), 'error' => 'form.end_at'],
        ];

        foreach ($invalidCases as $case) {
            Livewire::actingAs($manager)
                ->test(AddOfficeMember::class, ['club' => $club])
                ->set('form.userId', $member->id)
                ->set('form.positionId', $position->id)
                ->set('form.start_at', $case['start_at'])
                ->set('form.end_at', $case['end_at'])
                ->call('save')
                ->assertHasErrors($case['error']);
        }

        Livewire::actingAs($manager)
            ->test(AddOfficeMember::class, ['club' => $club])
            ->set('form.userId', $member->id)
            ->set('form.positionId', $position->id)
            ->set('form.start_at', today()->toDateString())
            ->set('form.end_at', '')
            ->call('save')
            ->assertHasErrors('form.end_at');

        $this->assertSame(0, Mandate::count());
    }

    public function test_candidate_lists_only_include_eligible_members_and_free_positions(): void
    {
        $club = $this->makeClub(['name' => 'Football Club']);
        $manager = $this->manager();
        $eligible = User::factory()->create(['first_name' => 'Eligible', 'last_name' => 'Membre']);
        $pending = User::factory()->create(['first_name' => 'Pending', 'last_name' => 'Membre']);
        $busy = User::factory()->create(['first_name' => 'Occupe', 'last_name' => 'Membre']);

        $club->users()->attach($eligible->id, [
            'join_at' => today()->toDateString(),
            'status' => MemberStatus::ACTIVE->value,
        ]);
        $club->users()->attach($pending->id, [
            'join_at' => null,
            'status' => MemberStatus::PENDING->value,
        ]);
        $club->users()->attach($busy->id, [
            'join_at' => today()->toDateString(),
            'status' => MemberStatus::ACTIVE->value,
        ]);

        $president = $this->position('Président');
        $secretary = $this->position('Secrétaire');
        $this->createMandate($club, $busy, $president, today()->subMonth(), today()->addYear());

        Livewire::actingAs($manager)
            ->test(AddOfficeMember::class, ['club' => $club])
            ->assertViewHas('candidates', fn ($candidates) => $candidates->pluck('id')->all() === [$eligible->id])
            ->assertViewHas('positions', fn ($positions) => $positions->pluck('id')->all() === [$secretary->id]);
    }

    public function test_member_can_be_selected_from_the_searchable_selector(): void
    {
        $club = $this->makeClub(['name' => 'Football Club']);
        $manager = $this->manager();
        $member = User::factory()->create(['first_name' => 'Ali', 'last_name' => 'Benali']);
        $otherMember = User::factory()->create(['first_name' => 'Sara', 'last_name' => 'Alami']);
        $outsider = User::factory()->create();

        foreach ([$member, $otherMember] as $user) {
            $club->users()->attach($user->id, [
                'join_at' => today()->toDateString(),
                'status' => MemberStatus::ACTIVE->value,
            ]);
        }

        Livewire::actingAs($manager)
            ->test(AddOfficeMember::class, ['club' => $club])
            ->set('form.userSearch', 'Benali')
            ->assertViewHas('candidates', fn ($candidates) => $candidates->pluck('id')->all() === [$member->id])
            ->call('selectMember', $member->id)
            ->assertSet('selectedMember.id', $member->id)
            ->assertSet('form.userId', $member->id)
            ->assertSet('form.userSearch', '')
            ->call('clearMember')
            ->assertSet('selectedMember', null)
            ->assertSet('form.userId', null)
            ->call('selectMember', $outsider->id)
            ->assertHasErrors('form.userId');
    }

    public function test_creating_a_mandate_grants_the_position_permissions_and_office_access(): void
    {
        $club = $this->makeClub(['name' => 'Football Club']);
        $manager = $this->manager();
        $member = $this->activeMember($club);
        $president = $this->position('Président');

        $this->attachPositionPermissions($president, [
            RolePermission::CLUBS_UPDATE,
            RolePermission::MANDATES_VIEW,
        ]);

        $permissionService = app(PermissionService::class);

        $this->assertFalse($permissionService->hasPermission($member, 'clubs.update', $club));

        Livewire::actingAs($manager)
            ->test(AddOfficeMember::class, ['club' => $club])
            ->set('form.userId', $member->id)
            ->set('form.positionId', $president->id)
            ->set('form.start_at', today()->toDateString())
            ->set('form.end_at', today()->addYear()->toDateString())
            ->call('save')
            ->assertHasNoErrors();

        $this->assertTrue($permissionService->hasPermission($member, 'clubs.update', $club));

        $this->actingAs($member)
            ->get(route('clubs.office', $club))
            ->assertOk()
            ->assertSee($member->full_name)
            ->assertSee('Président');
    }

    public function test_office_page_requires_the_view_mandate_permission(): void
    {
        $club = $this->makeClub(['name' => 'Football Club']);
        $memberViewer = $this->userWithPermissions(
            RolePermission::CLUBS_VIEW,
            RolePermission::MEMBERS_VIEW,
        );
        $officeViewer = $this->userWithPermissions(
            RolePermission::CLUBS_VIEW,
            RolePermission::MANDATES_VIEW,
            RolePermission::MANDATES_CREATE,
        );

        $this->actingAs($memberViewer)
            ->get(route('clubs.show', $club))
            ->assertOk()
            ->assertDontSee(route('clubs.office', $club));

        $this->actingAs($memberViewer)
            ->get(route('clubs.office', $club))
            ->assertForbidden();

        $this->actingAs($officeViewer)
            ->get(route('clubs.office', $club))
            ->assertOk()
            ->assertSee('Ajouter un membre du bureau');
    }

    public function test_club_parrain_can_view_the_office_of_his_club_only(): void
    {
        $parrain = $this->userWithPermissions(
            RolePermission::CLUBS_VIEW,
            RolePermission::MEMBERS_VIEW,
        );
        $football = $this->makeClub([
            'name' => 'Football Club',
            'parrain_id' => $parrain->id,
        ]);
        $basketball = $this->makeClub(['name' => 'Basketball Club']);
        $member = $this->activeMember($football);
        $this->createMandate(
            $football,
            $member,
            $this->position('Président'),
            today()->subMonth(),
            today()->addYear(),
        );

        $this->actingAs($parrain)
            ->get(route('clubs.show', $football))
            ->assertOk()
            ->assertSee(route('clubs.office', $football));

        $this->actingAs($parrain)
            ->get(route('clubs.office', $football))
            ->assertOk()
            ->assertSee($member->full_name)
            ->assertSee('Président')
            ->assertDontSee('Ajouter un membre du bureau');

        $this->actingAs($parrain)
            ->get(route('clubs.office', $basketball))
            ->assertForbidden();
    }

    public function test_manager_can_delete_a_mandate_without_affecting_membership(): void
    {
        $club = $this->makeClub(['name' => 'Football Club']);
        $manager = $this->manager();
        $member = $this->activeMember($club);
        $position = $this->position('Président');

        $mandate = $this->createMandate(
            $club,
            $member,
            $position,
            today()->subMonth(),
            today()->addYear(),
        );

        Livewire::actingAs($manager)
            ->test(DeleteMandate::class, ['mandate' => $mandate])
            ->call('delete')
            ->assertDispatched('mandate-deleted');

        $this->assertDatabaseMissing('mandates', ['id' => $mandate->id]);

        $membership = $club->users()->where('users.id', $member->id)->first();

        $this->assertNotNull($membership);
        $this->assertSame(MemberStatus::ACTIVE->value, $membership->pivot->status);
        $this->assertNotNull($membership->pivot->join_at);
    }

    public function test_expired_mandate_can_be_deleted_without_affecting_membership(): void
    {
        $club = $this->makeClub(['name' => 'Football Club']);
        $manager = $this->manager();
        $member = $this->activeMember($club);
        $position = $this->position('Président');

        $mandate = $this->createMandate(
            $club,
            $member,
            $position,
            today()->subYear(),
            today()->subDay(),
        );

        Livewire::actingAs($manager)
            ->test(DeleteMandate::class, ['mandate' => $mandate])
            ->call('delete')
            ->assertDispatched('mandate-deleted');

        $this->assertDatabaseMissing('mandates', ['id' => $mandate->id]);

        $membership = $club->users()->where('users.id', $member->id)->first();

        $this->assertNotNull($membership);
        $this->assertSame(MemberStatus::ACTIVE->value, $membership->pivot->status);
    }

    public function test_a_user_without_delete_mandate_permission_cannot_delete_a_mandate(): void
    {
        $club = $this->makeClub(['name' => 'Football Club']);
        $member = $this->activeMember($club);
        $position = $this->position('Président');

        $mandate = $this->createMandate(
            $club,
            $member,
            $position,
            today()->subMonth(),
            today()->addYear(),
        );

        $viewer = $this->userWithPermissions(
            RolePermission::CLUBS_VIEW,
            RolePermission::MANDATES_VIEW,
            RolePermission::MANDATES_CREATE,
            RolePermission::MANDATES_UPDATE,
        );

        Livewire::actingAs($viewer)
            ->test(DeleteMandate::class, ['mandate' => $mandate])
            ->call('delete')
            ->assertForbidden();

        $this->assertDatabaseHas('mandates', ['id' => $mandate->id]);
    }

    public function test_deleting_a_mandate_frees_the_position_and_the_member(): void
    {
        $club = $this->makeClub(['name' => 'Football Club']);
        $manager = $this->manager();
        $member = $this->activeMember($club);
        $president = $this->position('Président');

        $mandate = $this->createMandate(
            $club,
            $member,
            $president,
            today()->subMonth(),
            today()->addYear(),
        );

        Livewire::actingAs($manager)
            ->test(DeleteMandate::class, ['mandate' => $mandate])
            ->call('delete');

        Livewire::actingAs($manager)
            ->test(ClubOfficeMember::class, ['club' => $club])
            ->assertViewHas('members', fn ($members) => $members->isEmpty());

        Livewire::actingAs($manager)
            ->test(AddOfficeMember::class, ['club' => $club])
            ->assertViewHas('candidates', fn ($candidates) => $candidates->pluck('id')->all() === [$member->id])
            ->assertViewHas('positions', fn ($positions) => $positions->pluck('id')->all() === [$president->id]);
    }

    public function test_manager_can_update_a_mandate_position_and_dates(): void
    {
        $club = $this->makeClub(['name' => 'Football Club']);
        $manager = $this->manager();
        $member = $this->activeMember($club);
        $president = $this->position('Président');
        $secretary = $this->position('Secrétaire');

        $mandate = $this->createMandate(
            $club,
            $member,
            $president,
            today()->subMonth(),
            today()->addYear(),
        );

        $startAt = today()->subDays(10)->toDateString();
        $endAt = today()->addMonths(6)->toDateString();

        Livewire::actingAs($manager)
            ->test(EditMandate::class, ['mandate' => $mandate])
            ->set('form.positionId', $secretary->id)
            ->set('form.start_at', $startAt)
            ->set('form.end_at', $endAt)
            ->call('save')
            ->assertHasNoErrors()
            ->assertDispatched('mandate-updated');

        $mandate->refresh();

        $this->assertSame($member->id, $mandate->user_id);
        $this->assertSame($secretary->id, $mandate->position_id);
        $this->assertSame($club->id, $mandate->club_id);
        $this->assertSame($startAt, $mandate->start_at->toDateString());
        $this->assertSame($endAt, $mandate->end_at->toDateString());
        $this->assertSame(1, $club->users()->count());
    }

    public function test_updating_a_mandate_ignores_itself_for_conflict_rules(): void
    {
        $club = $this->makeClub(['name' => 'Football Club']);
        $manager = $this->manager();
        $member = $this->activeMember($club);
        $position = $this->position('Président');

        $mandate = $this->createMandate(
            $club,
            $member,
            $position,
            today()->subMonth(),
            today()->addYear(),
        );

        Livewire::actingAs($manager)
            ->test(EditMandate::class, ['mandate' => $mandate])
            ->call('save')
            ->assertHasNoErrors()
            ->assertDispatched('mandate-updated');

        $this->assertSame(1, Mandate::count());
    }

    public function test_updating_a_mandate_rejects_an_occupied_position(): void
    {
        $club = $this->makeClub(['name' => 'Football Club']);
        $manager = $this->manager();
        $ali = $this->activeMember($club);
        $sara = $this->activeMember($club);
        $president = $this->position('Président');
        $treasurer = $this->position('Trésorier');

        $mandate = $this->createMandate(
            $club,
            $ali,
            $president,
            today()->subMonth(),
            today()->addYear(),
        );
        $this->createMandate($club, $sara, $treasurer, today()->subMonth(), today()->addYear());

        Livewire::actingAs($manager)
            ->test(EditMandate::class, ['mandate' => $mandate])
            ->set('form.positionId', $treasurer->id)
            ->call('save')
            ->assertHasErrors('form.positionId');

        $this->assertSame($president->id, $mandate->refresh()->position_id);
    }

    public function test_updating_a_mandate_validates_dates(): void
    {
        $club = $this->makeClub(['name' => 'Football Club']);
        $manager = $this->manager();
        $member = $this->activeMember($club);
        $position = $this->position('Président');

        $mandate = $this->createMandate(
            $club,
            $member,
            $position,
            today()->subMonth(),
            today()->addYear(),
        );

        $invalidCases = [
            ['start_at' => today()->addDay()->toDateString(), 'end_at' => today()->addYear()->toDateString(), 'error' => 'form.start_at'],
            ['start_at' => today()->subDays(10)->toDateString(), 'end_at' => today()->subDays(5)->toDateString(), 'error' => 'form.end_at'],
            ['start_at' => today()->subDays(10)->toDateString(), 'end_at' => today()->subDays(15)->toDateString(), 'error' => 'form.end_at'],
        ];

        foreach ($invalidCases as $case) {
            Livewire::actingAs($manager)
                ->test(EditMandate::class, ['mandate' => $mandate])
                ->set('form.start_at', $case['start_at'])
                ->set('form.end_at', $case['end_at'])
                ->call('save')
                ->assertHasErrors($case['error']);
        }
    }

    public function test_edit_position_list_contains_current_and_free_positions_only(): void
    {
        $club = $this->makeClub(['name' => 'Football Club']);
        $manager = $this->manager();
        $ali = $this->activeMember($club);
        $sara = $this->activeMember($club);
        $president = $this->position('Président');
        $secretary = $this->position('Secrétaire');
        $treasurer = $this->position('Trésorier');

        $mandate = $this->createMandate(
            $club,
            $ali,
            $president,
            today()->subMonth(),
            today()->addYear(),
        );
        $this->createMandate($club, $sara, $treasurer, today()->subMonth(), today()->addYear());

        Livewire::actingAs($manager)
            ->test(EditMandate::class, ['mandate' => $mandate])
            ->assertViewHas('positions', function ($positions) use ($president, $secretary) {
                $ids = $positions->pluck('id')->all();
                sort($ids);

                $expected = [$president->id, $secretary->id];
                sort($expected);

                return $ids === $expected;
            });
    }

    public function test_a_user_without_update_mandate_permission_cannot_edit_a_mandate(): void
    {
        $club = $this->makeClub(['name' => 'Football Club']);
        $member = $this->activeMember($club);
        $position = $this->position('Président');

        $mandate = $this->createMandate(
            $club,
            $member,
            $position,
            today()->subMonth(),
            today()->addYear(),
        );

        $viewer = $this->userWithPermissions(
            RolePermission::CLUBS_VIEW,
            RolePermission::MANDATES_VIEW,
            RolePermission::MANDATES_CREATE,
            RolePermission::MANDATES_DELETE,
        );

        Livewire::actingAs($viewer)
            ->test(EditMandate::class, ['mandate' => $mandate])
            ->assertForbidden();
    }

    private function manager(): User
    {
        return $this->userWithPermissions(
            RolePermission::CLUBS_VIEW,
            RolePermission::MEMBERS_VIEW,
            RolePermission::MANDATES_VIEW,
            RolePermission::MANDATES_CREATE,
            RolePermission::MANDATES_UPDATE,
            RolePermission::MANDATES_DELETE,
        );
    }

    private function activeMember(Club $club): User
    {
        $user = User::factory()->create();

        $club->users()->attach($user->id, [
            'join_at' => today()->toDateString(),
            'status' => MemberStatus::ACTIVE->value,
        ]);

        return $user;
    }

    private function position(string $name): Position
    {
        return Position::firstOrCreate(['name' => $name]);
    }

    private function createMandate(
        Club $club,
        User $user,
        Position $position,
        mixed $startAt,
        mixed $endAt,
    ): Mandate {
        return Mandate::create([
            'user_id' => $user->id,
            'club_id' => $club->id,
            'position_id' => $position->id,
            'start_at' => $startAt->toDateString(),
            'end_at' => $endAt->toDateString(),
        ]);
    }

    private function attachPositionPermissions(Position $position, array $permissions): void
    {
        foreach ($permissions as $permission) {
            $model = Permission::firstOrCreate(['name' => $permission->value]);
            $position->permissions()->syncWithoutDetaching($model->id);
        }

        app(PositionPermissionCacheService::class)->forget($position);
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
