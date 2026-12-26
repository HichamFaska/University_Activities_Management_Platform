<?php

namespace Tests\Feature\Policies;

use App\Enums\MemberStatus;
use App\Enums\RolePermission;
use App\Models\Club;
use App\Models\Mandate;
use App\Models\Permission;
use App\Models\Position;
use App\Models\Role;
use App\Models\User;
use App\Policies\ClubPolicy;
use App\Services\Authorization\Position\PositionPermissionCacheService;
use App\Services\Authorization\Role\RolePermissionCacheService;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class ClubPolicyTest extends TestCase {

    use LazilyRefreshDatabase;

    private ClubPolicy $policy;

    protected function setUp(): void {
        parent::setUp();

        $this->policy = app(ClubPolicy::class);
    }

    public function test_administrateur_a_seulement_le_droit_de_consultation(): void
    {
        $club = $this->createClub('Football Club');
        $admin = $this->userWithPermissions([
            RolePermission::CLUBS_VIEW,
            RolePermission::MEMBERS_VIEW,
            RolePermission::MEMBERSHIPS_VIEW,
            RolePermission::MANDATES_VIEW_HISTORY,
        ]);

        $this->assertTrue($this->policy->viewAny($admin));
        $this->assertTrue($this->policy->view($admin, $club));
        $this->assertTrue($this->policy->viewMembers($admin, $club));
        $this->assertTrue($this->policy->viewMembershipRequests($admin, $club));
        $this->assertTrue($this->policy->viewMandateHistory($admin, $club));

        $this->assertFalse($this->policy->create($admin));
        $this->assertFalse($this->policy->update($admin, $club));
        $this->assertFalse($this->policy->delete($admin, $club));
        $this->assertFalse($this->policy->addMember($admin, $club));
        $this->assertFalse($this->policy->updateMember($admin, $club));
        $this->assertFalse($this->policy->deleteMember($admin, $club));
    }

    public function test_responsable_vie_etudiante_gere_tous_les_clubs_via_son_role(): void
    {
        $football = $this->createClub('Football Club');
        $basketball = $this->createClub('Basketball Club');
        $manager = $this->userWithPermissions([
            RolePermission::CLUBS_VIEW,
            RolePermission::CLUBS_CREATE,
            RolePermission::CLUBS_UPDATE,
            RolePermission::CLUBS_DELETE,
            RolePermission::MEMBERS_VIEW,
            RolePermission::MEMBERS_CREATE,
            RolePermission::MEMBERS_UPDATE,
            RolePermission::MEMBERS_DELETE,
            RolePermission::MEMBERSHIPS_VIEW,
            RolePermission::MANDATES_VIEW_HISTORY,
        ]);

        foreach ([$football, $basketball] as $club) {
            $this->assertTrue($this->policy->view($manager, $club));
            $this->assertTrue($this->policy->update($manager, $club));
            $this->assertTrue($this->policy->delete($manager, $club));
            $this->assertTrue($this->policy->viewMembers($manager, $club));
            $this->assertTrue($this->policy->viewMembershipRequests($manager, $club));
            $this->assertTrue($this->policy->addMember($manager, $club));
            $this->assertTrue($this->policy->updateMember($manager, $club));
            $this->assertTrue($this->policy->deleteMember($manager, $club));
            $this->assertTrue($this->policy->viewMandateHistory($manager, $club));
        }

        $this->assertTrue($this->policy->create($manager));
    }

    public function test_president_limite_a_son_propre_club_avec_mandat_actif(): void
    {
        $football = $this->createClub('Football Club');
        $basketball = $this->createClub('Basketball Club');
        $president = $this->createPresident($football);

        $this->assertTrue($this->policy->viewAny($president));
        $this->assertTrue($this->policy->view($president, $basketball));
        $this->assertTrue($this->policy->update($president, $football));
        $this->assertTrue($this->policy->viewMembers($president, $football));
        $this->assertTrue($this->policy->viewMembershipRequests($president, $football));
        $this->assertTrue($this->policy->addMember($president, $football));
        $this->assertTrue($this->policy->updateMember($president, $football));
        $this->assertTrue($this->policy->deleteMember($president, $football));
        $this->assertTrue($this->policy->viewMandateHistory($president, $football));

        $this->assertFalse($this->policy->create($president));
        $this->assertFalse($this->policy->delete($president, $football));
        $this->assertFalse($this->policy->update($president, $basketball));
        $this->assertFalse($this->policy->viewMembers($president, $basketball));
        $this->assertFalse($this->policy->viewMembershipRequests($president, $basketball));
        $this->assertFalse($this->policy->addMember($president, $basketball));
        $this->assertFalse($this->policy->updateMember($president, $basketball));
        $this->assertFalse($this->policy->deleteMember($president, $basketball));
        $this->assertFalse($this->policy->viewMandateHistory($president, $basketball));
    }

    public function test_president_sans_mandat_actif_ou_sans_adhesion_active_est_refuse(): void
    {
        $club = $this->createClub('Football Club');

        $expired = $this->createPresident($club, mandateStart: today()->subYear(), mandateEnd: today()->subDay());
        $suspended = $this->createPresident($club, memberStatus: MemberStatus::SUSPENDED);
        $pending = $this->createPresident($club, memberStatus: MemberStatus::PENDING);

        foreach ([$expired, $suspended, $pending] as $user) {
            $this->assertFalse($this->policy->update($user, $club));
            $this->assertFalse($this->policy->viewMembers($user, $club));
            $this->assertFalse($this->policy->viewMembershipRequests($user, $club));
            $this->assertFalse($this->policy->addMember($user, $club));
            $this->assertFalse($this->policy->updateMember($user, $club));
            $this->assertFalse($this->policy->deleteMember($user, $club));
            $this->assertFalse($this->policy->viewMandateHistory($user, $club));
        }
    }

    public function test_un_membre_ne_peut_pas_modifier_ou_supprimer_sa_propre_adhesion(): void
    {
        $club = $this->createClub('Football Club');
        $president = $this->createPresident($club);
        $member = User::factory()->create();

        $this->assertFalse($this->policy->changeMemberStatus($president, $club, $president));
        $this->assertFalse($this->policy->removeMember($president, $club, $president));

        $this->assertTrue($this->policy->changeMemberStatus($president, $club, $member));
        $this->assertTrue($this->policy->removeMember($president, $club, $member));
    }

    public function test_utilisateur_avec_permission_peut_demander_a_adherer_sauf_si_deja_membre_ou_en_attente(): void
    {
        $club = $this->createClub('Football Club');
        $applicant = $this->userWithPermissions([
            RolePermission::MEMBERSHIPS_REQUEST,
        ]);

        $this->assertTrue($this->policy->requestMembership($applicant, $club));

        $club->users()->attach($applicant->id, [
            'join_at' => null,
            'status' => MemberStatus::PENDING->value,
        ]);

        $this->assertFalse($this->policy->requestMembership($applicant, $club));

        $club->users()->updateExistingPivot($applicant->id, [
            'status' => MemberStatus::ACTIVE->value,
            'join_at' => today()->toDateString(),
        ]);

        $this->assertFalse($this->policy->requestMembership($applicant, $club));

        $club->users()->updateExistingPivot($applicant->id, [
            'status' => MemberStatus::INACTIVE->value,
            'left_at' => today()->toDateString(),
        ]);

        $this->assertTrue($this->policy->requestMembership($applicant, $club));
    }

    public function test_utilisateur_sans_permission_ne_peut_pas_demander_a_adherer(): void
    {
        $club = $this->createClub('Football Club');
        $user = $this->userWithPermissions([
            RolePermission::CLUBS_VIEW,
            RolePermission::MEMBERS_VIEW,
        ]);

        $this->assertFalse($this->policy->requestMembership($user, $club));
    }

    public function test_approbation_et_refus_des_demandes_suivent_la_portee_du_club(): void
    {
        $football = $this->createClub('Football Club');
        $basketball = $this->createClub('Basketball Club');
        $president = $this->createPresident($football);
        $manager = $this->userWithPermissions([
            RolePermission::CLUBS_VIEW,
            RolePermission::MEMBERS_VIEW,
            RolePermission::MEMBERS_UPDATE,
        ]);
        $admin = $this->userWithPermissions([
            RolePermission::CLUBS_VIEW,
            RolePermission::MEMBERS_VIEW,
        ]);

        $this->assertTrue($this->policy->approveMembership($president, $football));
        $this->assertTrue($this->policy->rejectMembership($president, $football));
        $this->assertFalse($this->policy->approveMembership($president, $basketball));
        $this->assertFalse($this->policy->rejectMembership($president, $basketball));

        foreach ([$football, $basketball] as $club) {
            $this->assertTrue($this->policy->approveMembership($manager, $club));
            $this->assertTrue($this->policy->rejectMembership($manager, $club));
            $this->assertFalse($this->policy->approveMembership($admin, $club));
            $this->assertFalse($this->policy->rejectMembership($admin, $club));
        }
    }

    private function createClub(string $name): Club
    {
        return $this->makeClub(['name' => $name]);
    }

    private function createPresident(
        Club $club,
        MemberStatus $memberStatus = MemberStatus::ACTIVE,
        mixed $mandateStart = null,
        mixed $mandateEnd = null,
    ): User {
        $position = Position::firstOrCreate(['name' => 'Président']);

        foreach ([
            RolePermission::CLUBS_VIEW,
            RolePermission::CLUBS_UPDATE,
            RolePermission::MEMBERS_VIEW,
            RolePermission::MEMBERS_CREATE,
            RolePermission::MEMBERS_UPDATE,
            RolePermission::MEMBERS_DELETE,
            RolePermission::MEMBERSHIPS_VIEW,
            RolePermission::MANDATES_VIEW_HISTORY,
        ] as $permission) {
            $model = Permission::firstOrCreate(['name' => $permission->value]);
            $position->permissions()->syncWithoutDetaching($model->id);
        }

        app(PositionPermissionCacheService::class)->forget($position);

        $user = User::factory()->create();

        $club->users()->attach($user->id, [
            'join_at' => today()->subYear()->toDateString(),
            'status' => $memberStatus->value,
        ]);

        Mandate::create([
            'user_id' => $user->id,
            'club_id' => $club->id,
            'position_id' => $position->id,
            'start_at' => ($mandateStart ?? today()->subMonth())->toDateString(),
            'end_at' => ($mandateEnd ?? today()->addYear())->toDateString(),
        ]);

        return $user;
    }

    private function userWithPermissions(array $permissions): User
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
