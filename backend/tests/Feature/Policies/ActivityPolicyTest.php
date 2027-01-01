<?php

namespace Tests\Feature\Policies;

use App\Enums\ActivityStatus;
use App\Enums\MemberStatus;
use App\Enums\RolePermission;
use App\Enums\ValidationStatus;
use App\Models\Activity;
use App\Models\Permission;
use App\Models\Role;
use App\Models\User;
use App\Policies\ActivityPolicy;
use App\Services\Authorization\Role\RolePermissionCacheService;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Support\Facades\Gate;
use Tests\Concerns\InteractsWithActivityRegistration;
use Tests\TestCase;

class ActivityPolicyTest extends TestCase {

    use InteractsWithActivityRegistration;
    use LazilyRefreshDatabase;

    private ActivityPolicy $policy;

    protected function setUp(): void {
        parent::setUp();

        $this->policy = app(ActivityPolicy::class);
    }

    public function test_le_proprietaire_peut_soumettre_uniquement_un_brouillon(): void
    {
        $club = $this->makeClub(['name' => 'Club organisateur']);
        $owner = $this->createUserWithPermissions([RolePermission::ACTIVITIES_SUBMIT]);

        foreach (ActivityStatus::cases() as $status) {
            $activity = $this->createActivity($owner, ['status' => $status->value], [$club]);

            $expected = $status === ActivityStatus::DRAFT;

            $this->assertSame(
                $expected,
                $this->policy->submit($owner, $activity),
                "Statut testé : {$status->value}"
            );
        }
    }

    public function test_le_proprietaire_peut_resoumettre_uniquement_une_activite_rejetee(): void
    {
        $club = $this->makeClub(['name' => 'Club organisateur']);
        $owner = $this->createUserWithPermissions([RolePermission::ACTIVITIES_SUBMIT]);

        foreach (ActivityStatus::cases() as $status) {
            $activity = $this->createActivity($owner, ['status' => $status->value], [$club]);

            $expected = $status === ActivityStatus::REJECTED;

            $this->assertSame(
                $expected,
                $this->policy->resubmit($owner, $activity),
                "Statut testé : {$status->value}"
            );
        }
    }

    public function test_un_autre_utilisateur_sans_permission_ne_peut_pas_soumettre(): void
    {
        $owner = User::factory()->create();
        $other = User::factory()->create();
        $activity = $this->makeActivity($owner, ActivityStatus::DRAFT);

        $this->assertFalse($this->policy->submit($other, $activity));
    }

    public function test_un_utilisateur_ayant_la_permission_peut_archiver_uniquement_une_activite_validee_avec_bilan_approuve(): void
    {
        $owner = User::factory()->create();
        $archiver = $this->createUserWithPermissions([RolePermission::ACTIVITIES_ARCHIVE]);

        foreach (ActivityStatus::cases() as $status) {
            $activity = $this->makeActivity($owner, $status);

            if ($status === ActivityStatus::VALIDATED) {
                $activity->report()->create([
                    'user_id' => $owner->id,
                    'content' => 'Bilan approuvé',
                    'decision' => ValidationStatus::APPROVED,
                ]);
            }

            $this->assertSame(
                $status === ActivityStatus::VALIDATED,
                $this->policy->archive($archiver, $activity),
                "Statut testé : {$status->value}"
            );
        }
    }

    public function test_une_activite_sans_bilan_approuve_ne_peut_pas_etre_archivee(): void
    {
        $owner = User::factory()->create();
        $archiver = $this->createUserWithPermissions([RolePermission::ACTIVITIES_ARCHIVE]);
        $activity = $this->makeActivity($owner, ActivityStatus::VALIDATED);

        $this->assertFalse($this->policy->archive($archiver, $activity));

        foreach ([ValidationStatus::PENDING, ValidationStatus::REJECTED] as $decision) {
            $activity->report()->updateOrCreate(
                ['activity_id' => $activity->id],
                [
                    'user_id' => $owner->id,
                    'content' => 'Bilan',
                    'decision' => $decision,
                ],
            );

            $this->assertFalse($this->policy->archive($archiver, $activity->fresh()));
        }
    }

    public function test_le_createur_sans_permission_ne_peut_pas_archiver(): void
    {
        $owner = User::factory()->create();
        $activity = $this->makeActivity($owner, ActivityStatus::VALIDATED);

        $this->assertFalse($this->policy->archive($owner, $activity));
    }

    public function test_une_activite_validee_non_terminee_ne_peut_pas_etre_archivee(): void
    {
        $owner = User::factory()->create();
        $archiver = $this->createUserWithPermissions([RolePermission::ACTIVITIES_ARCHIVE]);

        $futureWithEnd = $this->createActivity($owner, [
            'status' => ActivityStatus::VALIDATED->value,
            'start_at' => now()->subDay(),
            'end_at' => now()->addDay(),
        ]);
        $futureWithoutEnd = $this->createActivity($owner, [
            'status' => ActivityStatus::VALIDATED->value,
            'start_at' => now()->addDay(),
            'end_at' => null,
        ]);
        $finished = $this->createActivity($owner, [
            'status' => ActivityStatus::VALIDATED->value,
            'start_at' => now()->subDays(2),
            'end_at' => now()->subDay(),
        ]);
        $finished->report()->create([
            'user_id' => $owner->id,
            'content' => 'Bilan approuvé',
            'decision' => ValidationStatus::APPROVED,
        ]);

        $this->assertFalse($this->policy->archive($archiver, $futureWithEnd));
        $this->assertFalse($this->policy->archive($archiver, $futureWithoutEnd));
        $this->assertTrue($this->policy->archive($archiver, $finished));
    }

    public function test_seul_le_proprietaire_ayant_la_permission_peut_modifier(): void
    {
        $club = $this->makeClub(['name' => 'Club organisateur']);
        $owner = $this->createUserWithPermissions([RolePermission::ACTIVITIES_UPDATE]);
        $other = $this->createUserWithPermissions([RolePermission::ACTIVITIES_UPDATE]);
        $activity = $this->createActivity($owner, ['status' => ActivityStatus::DRAFT->value], [$club]);

        $this->assertTrue($this->policy->update($owner, $activity));
        $this->assertFalse($this->policy->update($other, $activity));
    }

    public function test_les_permissions_controlent_les_actions_crud(): void
    {
        $owner = User::factory()->create();
        $other = User::factory()->create();
        $authorized = $this->userWithPermissions(
            RolePermission::ACTIVITIES_VIEW,
            RolePermission::ACTIVITIES_CREATE,
            RolePermission::ACTIVITIES_UPDATE,
            RolePermission::ACTIVITIES_DELETE,
        );
        $club = $this->makeClub(['name' => 'Club organisateur']);
        $activity = $this->createActivity($owner, ['status' => ActivityStatus::VALIDATED->value], [$club]);

        $this->assertFalse($this->policy->viewAny($other));
        $this->assertFalse($this->policy->create($other));
        $this->assertFalse($this->policy->view($other, $activity));
        $this->assertFalse($this->policy->update($other, $activity));
        $this->assertFalse($this->policy->delete($other, $activity));

        $this->assertTrue($this->policy->viewAny($authorized));
        $this->assertTrue($this->policy->create($authorized));
        $this->assertTrue($this->policy->view($authorized, $activity));
        $this->assertFalse($this->policy->update($authorized, $activity));
        $this->assertFalse($this->policy->delete($authorized, $activity));
    }

    public function test_un_utilisateur_autorise_ne_peut_voir_que_les_activites_validees_en_attente_ou_les_siennes(): void
    {
        $owner = User::factory()->create();
        $viewer = $this->userWithPermissions(RolePermission::ACTIVITIES_VIEW);

        foreach (ActivityStatus::cases() as $status) {
            $activity = $this->createActivity($owner, ['status' => $status->value]);

            $expected = in_array($status, [ActivityStatus::VALIDATED, ActivityStatus::PENDING], true);

            $this->assertSame(
                $expected,
                $this->policy->view($viewer, $activity),
                "Statut testé : {$status->value}"
            );
            $this->assertTrue($this->policy->view($owner, $activity));
        }
    }

    public function test_un_valideur_peut_voir_les_activites_en_attente_et_rejetees_uniquement(): void
    {
        $owner = User::factory()->create();
        $validator = $this->userWithPermissions(RolePermission::ACTIVITIES_VALIDATE);

        foreach (ActivityStatus::cases() as $status) {
            $activity = $this->createActivity($owner, ['status' => $status->value]);

            $expected = in_array($status, [ActivityStatus::PENDING, ActivityStatus::REJECTED], true);

            $this->assertSame(
                $expected,
                $this->policy->view($validator, $activity),
                "Statut testé : {$status->value}"
            );
        }
    }

    public function test_un_archiviste_peut_voir_les_activites_archivees(): void
    {
        $owner = User::factory()->create();
        $archivist = $this->userWithPermissions(RolePermission::ACTIVITIES_ARCHIVE);
        $archived = $this->createActivity($owner, ['status' => ActivityStatus::ARCHIVED->value]);

        $this->assertTrue($this->policy->viewArchived($archivist));
        $this->assertTrue($this->policy->view($archivist, $archived));
        $this->assertTrue($this->policy->view($owner, $archived));
    }

    public function test_un_utilisateur_sans_permission_ne_peut_pas_voir_les_activites_archivees(): void
    {
        $owner = User::factory()->create();
        $viewer = $this->userWithPermissions(RolePermission::ACTIVITIES_VIEW);
        $archived = $this->createActivity($owner, ['status' => ActivityStatus::ARCHIVED->value]);

        $this->assertFalse($this->policy->viewArchived($viewer));
        $this->assertFalse($this->policy->view($viewer, $archived));
    }

    public function test_le_proprietaire_sans_permission_peut_consulter_mais_pas_supprimer(): void
    {
        $owner = User::factory()->create();
        $other = User::factory()->create();
        $activity = $this->makeActivity($owner, ActivityStatus::DRAFT);

        $this->assertTrue($this->policy->view($owner, $activity));
        $this->assertFalse($this->policy->delete($owner, $activity));
        $this->assertFalse($this->policy->view($other, $activity));
        $this->assertFalse($this->policy->delete($other, $activity));
    }

    public function test_un_membre_du_bureau_ne_peut_pas_gerer_l_activite_d_un_autre(): void
    {
        $organizingClub = $this->makeClub(['name' => 'Club organisateur']);
        $owner = User::factory()->create();
        $position = $this->createPositionWithPermissions('Président', [
            RolePermission::ACTIVITIES_VIEW,
            RolePermission::ACTIVITIES_UPDATE,
            RolePermission::ACTIVITIES_DELETE,
            RolePermission::ACTIVITIES_SUBMIT,
        ]);

        $president = $this->createUserWithPermissions([]);
        $this->addMember($organizingClub, $president);
        $this->giveMandate($organizingClub, $president, $position);

        $draft = $this->createActivity($owner, ['status' => ActivityStatus::DRAFT], [$organizingClub]);
        $rejected = $this->createActivity($owner, ['status' => ActivityStatus::REJECTED], [$organizingClub]);

        $this->assertFalse($this->policy->update($president, $draft));
        $this->assertFalse($this->policy->delete($president, $draft));
        $this->assertFalse($this->policy->submit($president, $draft));
        $this->assertFalse($this->policy->resubmit($president, $rejected));
    }

    /*
    |--------------------------------------------------------------------------
    | Participation
    |--------------------------------------------------------------------------
    */

    public function test_le_createur_ne_peut_pas_participer_meme_s_il_est_membre_actif_et_autorise(): void
    {
        $club = $this->makeClub(['name' => 'Club organisateur']);
        $owner = $this->createUserWithPermissions([RolePermission::ACTIVITIES_PARTICIPATE]);
        $this->addMember($club, $owner);
        $activity = $this->createActivity($owner, [], [$club]);

        $this->assertFalse($this->policy->participate($owner, $activity));
    }

    public function test_participer_necessite_la_permission_activities_participate(): void
    {
        $club = $this->makeClub(['name' => 'Club organisateur']);
        $owner = User::factory()->create();
        $activity = $this->createActivity($owner, [], [$club]);

        $memberWithoutPermission = User::factory()->create();
        $this->addMember($club, $memberWithoutPermission);

        $eligibleMember = $this->eligibleParticipant($club);

        $this->assertFalse($this->policy->participate($memberWithoutPermission, $activity));
        $this->assertTrue($this->policy->participate($eligibleMember, $activity));
    }

    public function test_participer_necessite_une_activite_validee(): void
    {
        $club = $this->makeClub(['name' => 'Club organisateur']);
        $owner = User::factory()->create();
        $member = $this->eligibleParticipant($club);

        foreach (ActivityStatus::cases() as $status) {
            $activity = $this->createActivity($owner, ['status' => $status->value], [$club]);

            $this->assertSame(
                $status === ActivityStatus::VALIDATED,
                $this->policy->participate($member, $activity),
                "Statut testé : {$status->value}"
            );
        }
    }

    public function test_participer_respecte_la_fenetre_d_inscription(): void
    {
        $club = $this->makeClub(['name' => 'Club organisateur']);
        $owner = User::factory()->create();
        $member = $this->eligibleParticipant($club);

        $openActivity = $this->createActivity($owner, [], [$club]);
        $notStartedActivity = $this->createActivity($owner, [
            'registration_starts_at' => now()->addDay(),
            'registration_ends_at' => now()->addDays(2),
        ], [$club]);
        $closedActivity = $this->createActivity($owner, [
            'registration_starts_at' => now()->subDays(2),
            'registration_ends_at' => now()->subDay(),
        ], [$club]);
        $activityWithoutWindow = $this->createActivity($owner, [
            'registration_starts_at' => null,
            'registration_ends_at' => null,
        ], [$club]);

        $this->assertTrue($this->policy->participate($member, $openActivity));
        $this->assertFalse($this->policy->participate($member, $notStartedActivity));
        $this->assertFalse($this->policy->participate($member, $closedActivity));
        $this->assertTrue($this->policy->participate($member, $activityWithoutWindow));
    }

    public function test_participer_est_reserve_aux_membres_actifs_du_club_organisateur(): void
    {
        $club = $this->makeClub(['name' => 'Club organisateur']);
        $owner = User::factory()->create();
        $activity = $this->createActivity($owner, [], [$club]);

        $activeMember = $this->eligibleParticipant($club);

        $this->assertTrue($this->policy->participate($activeMember, $activity));

        foreach ([MemberStatus::PENDING, MemberStatus::INACTIVE, MemberStatus::SUSPENDED] as $status) {
            $member = $this->createUserWithPermissions([RolePermission::ACTIVITIES_PARTICIPATE]);
            $this->addMember($club, $member, $status);

            $this->assertFalse(
                $this->policy->participate($member, $activity),
                "Statut de membre testé : {$status->value}"
            );
        }

        $nonMember = $this->createUserWithPermissions([RolePermission::ACTIVITIES_PARTICIPATE]);
        $this->assertFalse($this->policy->participate($nonMember, $activity));
    }

    public function test_un_membre_actif_d_un_autre_club_ne_peut_pas_participer(): void
    {
        $organizingClub = $this->makeClub(['name' => 'Club organisateur']);
        $otherClub = $this->makeClub(['name' => 'Autre club']);
        $owner = User::factory()->create();
        $activity = $this->createActivity($owner, [], [$organizingClub]);

        $memberOfOtherClub = $this->eligibleParticipant($otherClub);

        $this->assertFalse($this->policy->participate($memberOfOtherClub, $activity));
    }

    public function test_un_membre_du_bureau_du_club_organisateur_ne_peut_pas_participer(): void
    {
        $club = $this->makeClub(['name' => 'Club organisateur']);
        $owner = User::factory()->create();
        $activity = $this->createActivity($owner, [], [$club]);

        foreach (['Président', 'Vice-président', 'Secrétaire'] as $positionName) {
            $position = $this->createPositionWithPermissions($positionName, []);
            $member = $this->eligibleParticipant($club);
            $this->giveMandate($club, $member, $position);

            $this->assertFalse(
                $this->policy->participate($member, $activity),
                "Poste testé : {$positionName}"
            );
        }
    }

    public function test_un_mandat_expire_ou_futur_ne_bloque_pas_la_participation(): void
    {
        $club = $this->makeClub(['name' => 'Club organisateur']);
        $owner = User::factory()->create();
        $activity = $this->createActivity($owner, [], [$club]);
        $position = $this->createPositionWithPermissions('Président', []);

        $memberWithExpiredMandate = $this->eligibleParticipant($club);
        $this->giveMandate($club, $memberWithExpiredMandate, $position, now()->subMonths(2), now()->subMonth());

        $memberWithFutureMandate = $this->eligibleParticipant($club);
        $this->giveMandate($club, $memberWithFutureMandate, $position, now()->addMonth(), now()->addMonths(2));

        $this->assertTrue($this->policy->participate($memberWithExpiredMandate, $activity));
        $this->assertTrue($this->policy->participate($memberWithFutureMandate, $activity));
    }

    public function test_un_mandat_dans_un_autre_club_ne_bloque_pas_la_participation(): void
    {
        $organizingClub = $this->makeClub(['name' => 'Club organisateur']);
        $otherClub = $this->makeClub(['name' => 'Autre club']);
        $owner = User::factory()->create();
        $activity = $this->createActivity($owner, [], [$organizingClub]);
        $position = $this->createPositionWithPermissions('Président', []);

        $member = $this->eligibleParticipant($organizingClub);
        $this->giveMandate($otherClub, $member, $position);

        $this->assertTrue($this->policy->participate($member, $activity));
    }

    public function test_participer_est_possible_si_le_membre_appartient_a_l_un_des_clubs_organisateurs(): void
    {
        $firstClub = $this->makeClub(['name' => 'Premier club']);
        $secondClub = $this->makeClub(['name' => 'Deuxième club']);
        $owner = User::factory()->create();
        $activity = $this->createActivity($owner, [], [$firstClub, $secondClub]);
        $position = $this->createPositionWithPermissions('Président', []);

        $memberOfSecondClub = $this->eligibleParticipant($secondClub);
        $this->assertTrue($this->policy->participate($memberOfSecondClub, $activity));

        $this->giveMandate($secondClub, $memberOfSecondClub, $position);
        $this->assertFalse($this->policy->participate($memberOfSecondClub, $activity));
    }

    public function test_participer_est_refuse_si_l_activite_n_a_aucun_club_organisateur(): void
    {
        $club = $this->makeClub(['name' => 'Club']);
        $owner = User::factory()->create();
        $activity = $this->createActivity($owner);
        $member = $this->eligibleParticipant($club);

        $this->assertFalse($this->policy->participate($member, $activity));
    }

    /*
    |--------------------------------------------------------------------------
    | Consultation des participants
    |--------------------------------------------------------------------------
    */

    public function test_le_createur_peut_voir_les_participants_sans_permission(): void
    {
        $owner = User::factory()->create();
        $other = User::factory()->create();
        $activity = $this->makeActivity($owner, ActivityStatus::VALIDATED);

        $this->assertTrue($this->policy->viewParticipants($owner, $activity));
        $this->assertFalse($this->policy->viewParticipants($other, $activity));
    }

    public function test_un_role_avec_la_permission_peut_voir_les_participants(): void
    {
        $owner = User::factory()->create();
        $club = $this->makeClub(['name' => 'Club organisateur']);
        $activity = $this->createActivity($owner, [], [$club]);
        $manager = $this->managerWithViewParticipantsPermission();
        $regularUser = User::factory()->create();

        $this->assertTrue($this->policy->viewParticipants($manager, $activity));
        $this->assertFalse($this->policy->viewParticipants($regularUser, $activity));
    }

    public function test_un_membre_du_bureau_du_club_organisateur_peut_voir_les_participants(): void
    {
        $club = $this->makeClub(['name' => 'Club organisateur']);
        $owner = User::factory()->create();
        $activity = $this->createActivity($owner, [], [$club]);

        foreach (['Président', 'Vice-président', 'Secrétaire'] as $positionName) {
            $position = $this->createPositionWithPermissions(
                $positionName,
                [RolePermission::ACTIVITIES_VIEW_PARTICIPANTS]
            );
            $member = User::factory()->create();
            $this->addMember($club, $member);
            $this->giveMandate($club, $member, $position);

            $this->assertTrue(
                $this->policy->viewParticipants($member, $activity),
                "Poste testé : {$positionName}"
            );
        }
    }

    public function test_un_membre_du_bureau_d_un_autre_club_ne_peut_pas_voir_les_participants(): void
    {
        $organizingClub = $this->makeClub(['name' => 'Club organisateur']);
        $otherClub = $this->makeClub(['name' => 'Autre club']);
        $owner = User::factory()->create();
        $activity = $this->createActivity($owner, [], [$organizingClub]);
        $position = $this->createPositionWithPermissions(
            'Président',
            [RolePermission::ACTIVITIES_VIEW_PARTICIPANTS]
        );

        $presidentOfOtherClub = User::factory()->create();
        $this->addMember($otherClub, $presidentOfOtherClub);
        $this->giveMandate($otherClub, $presidentOfOtherClub, $position);

        $this->assertFalse($this->policy->viewParticipants($presidentOfOtherClub, $activity));

        $memberOfBothClubs = User::factory()->create();
        $this->addMember($organizingClub, $memberOfBothClubs);
        $this->addMember($otherClub, $memberOfBothClubs);
        $this->giveMandate($otherClub, $memberOfBothClubs, $position);

        $this->assertFalse($this->policy->viewParticipants($memberOfBothClubs, $activity));
    }

    public function test_un_mandat_expire_ou_futur_ne_donne_pas_acces_aux_participants(): void
    {
        $club = $this->makeClub(['name' => 'Club organisateur']);
        $owner = User::factory()->create();
        $activity = $this->createActivity($owner, [], [$club]);
        $position = $this->createPositionWithPermissions(
            'Président',
            [RolePermission::ACTIVITIES_VIEW_PARTICIPANTS]
        );

        $expiredPresident = User::factory()->create();
        $this->addMember($club, $expiredPresident);
        $this->giveMandate($club, $expiredPresident, $position, now()->subMonths(2), now()->subMonth());

        $futurePresident = User::factory()->create();
        $this->addMember($club, $futurePresident);
        $this->giveMandate($club, $futurePresident, $position, now()->addMonth(), now()->addMonths(2));

        $this->assertFalse($this->policy->viewParticipants($expiredPresident, $activity));
        $this->assertFalse($this->policy->viewParticipants($futurePresident, $activity));
    }

    public function test_un_membre_du_bureau_qui_n_est_pas_membre_actif_ne_peut_pas_voir_les_participants(): void
    {
        $club = $this->makeClub(['name' => 'Club organisateur']);
        $owner = User::factory()->create();
        $activity = $this->createActivity($owner, [], [$club]);
        $position = $this->createPositionWithPermissions(
            'Président',
            [RolePermission::ACTIVITIES_VIEW_PARTICIPANTS]
        );

        $pendingPresident = User::factory()->create();
        $this->addMember($club, $pendingPresident, MemberStatus::PENDING);
        $this->giveMandate($club, $pendingPresident, $position);

        $nonMemberPresident = User::factory()->create();
        $this->giveMandate($club, $nonMemberPresident, $position);

        $this->assertFalse($this->policy->viewParticipants($pendingPresident, $activity));
        $this->assertFalse($this->policy->viewParticipants($nonMemberPresident, $activity));
    }

    public function test_un_membre_du_bureau_de_l_un_des_clubs_organisateurs_peut_voir_les_participants(): void
    {
        $firstClub = $this->makeClub(['name' => 'Premier club']);
        $secondClub = $this->makeClub(['name' => 'Deuxième club']);
        $owner = User::factory()->create();
        $activity = $this->createActivity($owner, [], [$firstClub, $secondClub]);
        $position = $this->createPositionWithPermissions(
            'Président',
            [RolePermission::ACTIVITIES_VIEW_PARTICIPANTS]
        );

        $president = User::factory()->create();
        $this->addMember($secondClub, $president);
        $this->giveMandate($secondClub, $president, $position);

        $this->assertTrue($this->policy->viewParticipants($president, $activity));
    }

    public function test_la_gate_utilise_la_policy_pour_participer_et_voir_les_participants(): void
    {
        $club = $this->makeClub(['name' => 'Club organisateur']);
        $otherClub = $this->makeClub(['name' => 'Autre club']);
        $owner = User::factory()->create();
        $activity = $this->createActivity($owner, [], [$club]);
        $member = $this->eligibleParticipant($club);

        $this->assertTrue(Gate::forUser($member)->allows('participate', $activity));
        $this->assertFalse(Gate::forUser($owner)->allows('participate', $activity));

        $position = $this->createPositionWithPermissions(
            'Président',
            [RolePermission::ACTIVITIES_VIEW_PARTICIPANTS]
        );
        $presidentOfOtherClub = User::factory()->create();
        $this->addMember($otherClub, $presidentOfOtherClub);
        $this->giveMandate($otherClub, $presidentOfOtherClub, $position);

        $this->assertFalse(Gate::forUser($presidentOfOtherClub)->allows('viewParticipants', $activity));
        $this->assertTrue(Gate::forUser($owner)->allows('viewParticipants', $activity));
    }

    private function userWithPermissions(RolePermission ...$permissions): User
    {
        $role = Role::create(['name' => 'Rôle '.uniqid()]);

        foreach ($permissions as $permission) {
            $model = Permission::firstOrCreate(['name' => $permission->value]);
            $role->permissions()->attach($model);
        }

        app(RolePermissionCacheService::class)->forget($role);

        return User::factory()->create(['role_id' => $role->id]);
    }

    private function makeActivity(User $owner, ActivityStatus $status): Activity {
        return Activity::create([
            'title' => "Tournoi {$status->value} ".uniqid(),
            'start_at' => '2026-12-20 10:00:00',
            'status' => $status->value,
            'user_id' => $owner->id,
        ]);
    }
}
