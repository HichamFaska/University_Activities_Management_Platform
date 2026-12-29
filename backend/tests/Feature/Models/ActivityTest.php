<?php

namespace Tests\Feature\Models;

use App\Enums\MemberStatus;
use App\Models\Club;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Support\Carbon;
use Tests\Concerns\InteractsWithActivityRegistration;
use Tests\TestCase;

class ActivityTest extends TestCase {

    use InteractsWithActivityRegistration;
    use LazilyRefreshDatabase;

    protected function tearDown(): void {
        Carbon::setTestNow();

        parent::tearDown();
    }

    /*
    |--------------------------------------------------------------------------
    | Fenêtre d'inscription
    |--------------------------------------------------------------------------
    */

    public function test_les_inscriptions_sont_ouvertes_sans_dates_limites(): void
    {
        $activity = $this->createActivity(User::factory()->create(), [
            'registration_starts_at' => null,
            'registration_ends_at' => null,
        ]);

        $this->assertTrue($activity->isRegistrationOpen());
    }

    public function test_les_inscriptions_sont_ouvertes_dans_la_fenetre(): void
    {
        Carbon::setTestNow('2026-12-29 12:00:00');

        $activity = $this->createActivity(User::factory()->create(), [
            'registration_starts_at' => '2026-12-29 10:00:00',
            'registration_ends_at' => '2026-12-29 14:00:00',
        ]);

        $this->assertTrue($activity->isRegistrationOpen());
    }

    public function test_les_inscriptions_sont_ouvertes_aux_bornes_de_la_fenetre(): void
    {
        $activity = $this->createActivity(User::factory()->create(), [
            'registration_starts_at' => '2026-12-29 10:00:00',
            'registration_ends_at' => '2026-12-29 14:00:00',
        ]);

        Carbon::setTestNow('2026-12-29 10:00:00');
        $this->assertTrue($activity->isRegistrationOpen());

        Carbon::setTestNow('2026-12-29 14:00:00');
        $this->assertTrue($activity->isRegistrationOpen());
    }

    public function test_les_inscriptions_sont_fermees_avant_l_ouverture(): void
    {
        Carbon::setTestNow('2026-12-29 09:59:59');

        $activity = $this->createActivity(User::factory()->create(), [
            'registration_starts_at' => '2026-12-29 10:00:00',
            'registration_ends_at' => '2026-12-29 14:00:00',
        ]);

        $this->assertFalse($activity->isRegistrationOpen());
    }

    public function test_les_inscriptions_sont_fermees_apres_la_cloture(): void
    {
        Carbon::setTestNow('2026-12-29 14:00:01');

        $activity = $this->createActivity(User::factory()->create(), [
            'registration_starts_at' => '2026-12-29 10:00:00',
            'registration_ends_at' => '2026-12-29 14:00:00',
        ]);

        $this->assertFalse($activity->isRegistrationOpen());
    }

    /*
    |--------------------------------------------------------------------------
    | Fin d'activité
    |--------------------------------------------------------------------------
    */

    public function test_une_activite_est_terminee_quand_sa_date_de_fin_est_passee(): void
    {
        Carbon::setTestNow('2026-12-29 12:00:00');

        $activity = $this->createActivity(User::factory()->create(), [
            'start_at' => '2026-12-20 10:00:00',
            'end_at' => '2026-12-29 11:00:00',
        ]);

        $this->assertTrue($activity->isFinished());
    }

    public function test_une_activite_n_est_pas_terminee_quand_sa_date_de_fin_est_future(): void
    {
        Carbon::setTestNow('2026-12-29 12:00:00');

        $activity = $this->createActivity(User::factory()->create(), [
            'start_at' => '2026-12-20 10:00:00',
            'end_at' => '2026-12-29 13:00:00',
        ]);

        $this->assertFalse($activity->isFinished());
    }

    public function test_une_activite_sans_date_de_fin_est_terminee_quand_sa_date_de_debut_est_passee(): void
    {
        Carbon::setTestNow('2026-12-29 12:00:00');

        $activity = $this->createActivity(User::factory()->create(), [
            'start_at' => '2026-12-29 11:00:00',
            'end_at' => null,
        ]);

        $this->assertTrue($activity->isFinished());
    }

    public function test_une_activite_sans_date_de_fin_n_est_pas_terminee_quand_sa_date_de_debut_est_future(): void
    {
        Carbon::setTestNow('2026-12-29 12:00:00');

        $activity = $this->createActivity(User::factory()->create(), [
            'start_at' => '2026-12-29 13:00:00',
            'end_at' => null,
        ]);

        $this->assertFalse($activity->isFinished());
    }

    /*
    |--------------------------------------------------------------------------
    | Relations
    |--------------------------------------------------------------------------
    */

    public function test_une_activite_et_un_utilisateur_sont_lies_par_la_table_activity_user(): void
    {
        $owner = User::factory()->create();
        $participant = User::factory()->create();
        $activity = $this->createActivity($owner);

        $activity->registeredUsers()->attach($participant->id);

        $activity->refresh();
        $participant->refresh();

        $this->assertTrue($activity->registeredUsers->contains($participant));
        $this->assertTrue($participant->registeredActivities->contains($activity));
        $this->assertNotNull($activity->registeredUsers->first()->pivot->created_at);
    }

    public function test_un_participant_peut_etre_desinscrit_de_l_activite(): void
    {
        $owner = User::factory()->create();
        $participant = User::factory()->create();
        $activity = $this->createActivity($owner);

        $activity->registeredUsers()->attach($participant->id);
        $activity->registeredUsers()->detach($participant->id);

        $this->assertFalse($activity->registeredUsers()->where('user_id', $participant->id)->exists());
    }

    /*
    |--------------------------------------------------------------------------
    | User::canParticipateIn()
    |--------------------------------------------------------------------------
    */

    public function test_un_membre_actif_du_club_organisateur_peut_participer(): void
    {
        $club = $this->makeClub(['name' => 'Club organisateur']);
        $activity = $this->createActivity(User::factory()->create(), [], [$club]);
        $member = User::factory()->create();
        $this->addMember($club, $member);

        $this->assertTrue($member->canParticipateIn($activity));
    }

    public function test_un_membre_du_club_avec_un_statut_non_actif_ne_peut_pas_participer(): void
    {
        $club = $this->makeClub(['name' => 'Club organisateur']);
        $activity = $this->createActivity(User::factory()->create(), [], [$club]);

        foreach ([
            MemberStatus::PENDING,
            MemberStatus::INACTIVE,
            MemberStatus::SUSPENDED,
        ] as $status) {
            $member = User::factory()->create();
            $this->addMember($club, $member, $status);

            $this->assertFalse(
                $member->canParticipateIn($activity),
                "Statut de membre testé : {$status->value}"
            );
        }
    }

    public function test_un_non_membre_ne_peut_pas_participer(): void
    {
        $club = $this->makeClub(['name' => 'Club organisateur']);
        $activity = $this->createActivity(User::factory()->create(), [], [$club]);
        $user = User::factory()->create();

        $this->assertFalse($user->canParticipateIn($activity));
    }

    public function test_un_membre_actif_d_un_autre_club_ne_peut_pas_participer(): void
    {
        $organizingClub = $this->makeClub(['name' => 'Club organisateur']);
        $otherClub = $this->makeClub(['name' => 'Autre club']);
        $activity = $this->createActivity(User::factory()->create(), [], [$organizingClub]);
        $member = User::factory()->create();
        $this->addMember($otherClub, $member);

        $this->assertFalse($member->canParticipateIn($activity));
    }

    public function test_un_membre_actif_d_un_des_clubs_organisateurs_peut_participer(): void
    {
        $firstClub = $this->makeClub(['name' => 'Premier club']);
        $secondClub = $this->makeClub(['name' => 'Deuxième club']);
        $activity = $this->createActivity(User::factory()->create(), [], [$firstClub, $secondClub]);
        $member = User::factory()->create();
        $this->addMember($secondClub, $member);

        $this->assertTrue($member->canParticipateIn($activity));
    }

    public function test_un_membre_avec_un_mandat_actif_dans_un_club_organisateur_ne_peut_pas_participer(): void
    {
        $club = $this->makeClub(['name' => 'Club organisateur']);
        $activity = $this->createActivity(User::factory()->create(), [], [$club]);
        $position = $this->createPositionWithPermissions('Président', []);

        $member = User::factory()->create();
        $this->addMember($club, $member);
        $this->giveMandate($club, $member, $position);

        $this->assertFalse($member->canParticipateIn($activity));
    }

    public function test_un_mandat_expire_ne_bloque_pas_la_participation(): void
    {
        $club = $this->makeClub(['name' => 'Club organisateur']);
        $activity = $this->createActivity(User::factory()->create(), [], [$club]);
        $position = $this->createPositionWithPermissions('Président', []);

        $member = User::factory()->create();
        $this->addMember($club, $member);
        $this->giveMandate($club, $member, $position, now()->subMonths(2), now()->subMonth());

        $this->assertTrue($member->canParticipateIn($activity));
    }

    public function test_un_mandat_futur_ne_bloque_pas_la_participation(): void
    {
        $club = $this->makeClub(['name' => 'Club organisateur']);
        $activity = $this->createActivity(User::factory()->create(), [], [$club]);
        $position = $this->createPositionWithPermissions('Président', []);

        $member = User::factory()->create();
        $this->addMember($club, $member);
        $this->giveMandate($club, $member, $position, now()->addMonth(), now()->addMonths(2));

        $this->assertTrue($member->canParticipateIn($activity));
    }

    public function test_un_mandat_dans_un_autre_club_ne_bloque_pas_la_participation(): void
    {
        $organizingClub = $this->makeClub(['name' => 'Club organisateur']);
        $otherClub = $this->makeClub(['name' => 'Autre club']);
        $activity = $this->createActivity(User::factory()->create(), [], [$organizingClub]);
        $position = $this->createPositionWithPermissions('Président', []);

        $member = User::factory()->create();
        $this->addMember($organizingClub, $member);
        $this->giveMandate($otherClub, $member, $position);

        $this->assertTrue($member->canParticipateIn($activity));
    }

    public function test_un_mandat_dans_l_un_des_clubs_organisateurs_bloque_la_participation(): void
    {
        $firstClub = $this->makeClub(['name' => 'Premier club']);
        $secondClub = $this->makeClub(['name' => 'Deuxième club']);
        $activity = $this->createActivity(User::factory()->create(), [], [$firstClub, $secondClub]);
        $position = $this->createPositionWithPermissions('Président', []);

        $member = User::factory()->create();
        $this->addMember($firstClub, $member);
        $this->giveMandate($secondClub, $member, $position);

        $this->assertFalse($member->canParticipateIn($activity));
    }

    public function test_une_activite_sans_club_organisateur_n_accepte_aucun_participant(): void
    {
        $club = $this->makeClub(['name' => 'Club']);
        $activity = $this->createActivity(User::factory()->create());
        $member = User::factory()->create();
        $this->addMember($club, $member);

        $this->assertFalse($member->canParticipateIn($activity));
    }
}
