<?php

namespace Tests\Feature\Livewire\Activities;

use App\Enums\ActivityStatus;
use App\Enums\RolePermission;
use App\Livewire\Activities\ActivityRegistration;
use App\Models\Activity;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Livewire\Livewire;
use Tests\Concerns\InteractsWithActivityRegistration;
use Tests\TestCase;

class ActivityRegistrationTest extends TestCase {

    use InteractsWithActivityRegistration;
    use LazilyRefreshDatabase;

    protected function setUp(): void {
        parent::setUp();

        $this->withoutVite();
    }

    public function test_un_membre_eligible_voit_le_bouton_d_inscription(): void
    {
        [$club, $activity] = $this->makeRegistrationContext();
        $member = $this->eligibleParticipant($club);

        Livewire::actingAs($member)
            ->test(ActivityRegistration::class, ['activity' => $activity])
            ->assertSee("S'inscrire à l'activité", false)
            ->assertDontSee('Se désinscrire');
    }

    public function test_un_membre_eligible_peut_s_inscrire(): void
    {
        [$club, $activity] = $this->makeRegistrationContext();
        $member = $this->eligibleParticipant($club);

        Livewire::actingAs($member)
            ->test(ActivityRegistration::class, ['activity' => $activity])
            ->call('register')
            ->assertDispatched(
                'toast-show',
                fn (string $name, array $params): bool => $params['slots']['heading'] === 'Inscription réussie'
                    && $params['slots']['text'] === 'Vous êtes maintenant inscrit à cette activité.'
                    && $params['dataset']['variant'] === 'success'
            )
            ->assertSee('Se désinscrire')
            ->assertDontSee("S'inscrire à l'activité", false);

        $this->assertDatabaseHas('activity_user', [
            'activity_id' => $activity->id,
            'user_id' => $member->id,
        ]);
    }

    public function test_un_membre_deja_inscrit_voit_le_bouton_de_desinscription_et_ne_peut_pas_se_reinscrire(): void
    {
        [$club, $activity] = $this->makeRegistrationContext();
        $member = $this->eligibleParticipant($club);
        $activity->registeredUsers()->attach($member->id);

        Livewire::actingAs($member)
            ->test(ActivityRegistration::class, ['activity' => $activity])
            ->assertSee('Se désinscrire')
            ->assertDontSee("S'inscrire à l'activité", false)
            ->call('register')
            ->assertDispatched(
                'toast-show',
                fn (string $name, array $params): bool => $params['slots']['heading'] === 'Inscription impossible'
                    && $params['slots']['text'] === 'Vous êtes déjà inscrit à cette activité.'
                    && $params['dataset']['variant'] === 'danger'
            );

        $this->assertSame(1, $activity->registeredUsers()->where('user_id', $member->id)->count());
    }

    public function test_une_activite_complete_affiche_un_message_d_erreur_clair(): void
    {
        [$club, $activity] = $this->makeRegistrationContext(['capacity' => 1]);
        $member = $this->eligibleParticipant($club);
        $activity->registeredUsers()->attach(User::factory()->create()->id);

        Livewire::actingAs($member)
            ->test(ActivityRegistration::class, ['activity' => $activity])
            ->assertSee("S'inscrire à l'activité", false)
            ->call('register')
            ->assertDispatched(
                'toast-show',
                fn (string $name, array $params): bool => $params['slots']['heading'] === 'Inscription impossible'
                    && $params['slots']['text'] === "L'activité est complète : aucune place n'est disponible."
                    && $params['dataset']['variant'] === 'danger'
            );

        $this->assertDatabaseMissing('activity_user', [
            'activity_id' => $activity->id,
            'user_id' => $member->id,
        ]);
        $this->assertSame(1, $activity->registeredUsers()->count());
    }

    public function test_un_membre_inscrit_peut_se_desinscrire(): void
    {
        [$club, $activity] = $this->makeRegistrationContext();
        $member = $this->eligibleParticipant($club);
        $activity->registeredUsers()->attach($member->id);

        Livewire::actingAs($member)
            ->test(ActivityRegistration::class, ['activity' => $activity])
            ->call('unregister')
            ->assertDispatched(
                'toast-show',
                fn (string $name, array $params): bool => $params['slots']['heading'] === 'Désinscription'
                    && $params['slots']['text'] === 'Vous avez été désinscrit de cette activité.'
                    && $params['dataset']['variant'] === 'success'
            )
            ->assertSee("S'inscrire à l'activité", false)
            ->assertDontSee('Se désinscrire');

        $this->assertDatabaseMissing('activity_user', [
            'activity_id' => $activity->id,
            'user_id' => $member->id,
        ]);
    }

    public function test_la_desinscription_echoue_si_l_utilisateur_n_est_pas_inscrit(): void
    {
        [$club, $activity] = $this->makeRegistrationContext();
        $member = $this->eligibleParticipant($club);

        Livewire::actingAs($member)
            ->test(ActivityRegistration::class, ['activity' => $activity])
            ->call('unregister')
            ->assertDispatched(
                'toast-show',
                fn (string $name, array $params): bool => $params['slots']['heading'] === 'Erreur'
                    && $params['slots']['text'] === "Vous n'êtes pas inscrit à cette activité."
                    && $params['dataset']['variant'] === 'danger'
            );
    }

    public function test_le_createur_ne_voit_pas_le_bouton_et_ne_peut_pas_s_inscrire(): void
    {
        $club = $this->makeClub(['name' => 'Club organisateur']);
        $owner = $this->createUserWithPermissions([RolePermission::ACTIVITIES_PARTICIPATE]);
        $this->addMember($club, $owner);
        $activity = $this->createActivity($owner, [], [$club]);

        Livewire::actingAs($owner)
            ->test(ActivityRegistration::class, ['activity' => $activity])
            ->assertDontSee("S'inscrire à l'activité", false)
            ->assertDontSee('Se désinscrire')
            ->call('register')
            ->assertForbidden();

        $this->assertDatabaseMissing('activity_user', [
            'activity_id' => $activity->id,
            'user_id' => $owner->id,
        ]);
    }

    public function test_un_utilisateur_sans_permission_ne_voit_pas_le_bouton_et_ne_peut_pas_s_inscrire(): void
    {
        [$club, $activity] = $this->makeRegistrationContext();
        $member = User::factory()->create();
        $this->addMember($club, $member);

        Livewire::actingAs($member)
            ->test(ActivityRegistration::class, ['activity' => $activity])
            ->assertDontSee("S'inscrire à l'activité", false)
            ->call('register')
            ->assertForbidden();
    }

    public function test_un_non_membre_ne_voit_pas_le_bouton_et_ne_peut_pas_s_inscrire(): void
    {
        [, $activity] = $this->makeRegistrationContext();
        $user = $this->createUserWithPermissions([RolePermission::ACTIVITIES_PARTICIPATE]);

        Livewire::actingAs($user)
            ->test(ActivityRegistration::class, ['activity' => $activity])
            ->assertDontSee("S'inscrire à l'activité", false)
            ->call('register')
            ->assertForbidden();
    }

    public function test_un_membre_du_bureau_ne_voit_pas_le_bouton_et_ne_peut_pas_s_inscrire(): void
    {
        [$club, $activity] = $this->makeRegistrationContext();
        $position = $this->createPositionWithPermissions('Président', []);
        $member = $this->eligibleParticipant($club);
        $this->giveMandate($club, $member, $position);

        Livewire::actingAs($member)
            ->test(ActivityRegistration::class, ['activity' => $activity])
            ->assertDontSee("S'inscrire à l'activité", false)
            ->call('register')
            ->assertForbidden();
    }

    public function test_un_membre_avec_un_mandat_expire_peut_s_inscrire(): void
    {
        [$club, $activity] = $this->makeRegistrationContext();
        $position = $this->createPositionWithPermissions('Président', []);
        $member = $this->eligibleParticipant($club);
        $this->giveMandate($club, $member, $position, now()->subMonths(2), now()->subMonth());

        Livewire::actingAs($member)
            ->test(ActivityRegistration::class, ['activity' => $activity])
            ->assertSee("S'inscrire à l'activité", false)
            ->call('register')
            ->assertDispatched('toast-show');

        $this->assertDatabaseHas('activity_user', [
            'activity_id' => $activity->id,
            'user_id' => $member->id,
        ]);
    }

    public function test_une_activite_non_validee_masque_le_bouton_et_bloque_l_inscription(): void
    {
        $club = $this->makeClub(['name' => 'Club organisateur']);
        $owner = User::factory()->create();
        $member = $this->eligibleParticipant($club);

        foreach (ActivityStatus::cases() as $status) {
            if ($status === ActivityStatus::VALIDATED) {
                continue;
            }

            $activity = $this->createActivity($owner, ['status' => $status->value], [$club]);

            Livewire::actingAs($member)
                ->test(ActivityRegistration::class, ['activity' => $activity])
                ->assertDontSee("S'inscrire à l'activité", false)
                ->call('register')
                ->assertForbidden();
        }

        $this->assertDatabaseCount('activity_user', 0);
    }

    public function test_les_inscriptions_fermees_masquent_le_bouton_et_bloquent_l_inscription(): void
    {
        $club = $this->makeClub(['name' => 'Club organisateur']);
        $owner = User::factory()->create();
        $member = $this->eligibleParticipant($club);

        $notStarted = $this->createActivity($owner, [
            'registration_starts_at' => now()->addDay(),
            'registration_ends_at' => now()->addDays(2),
        ], [$club]);

        $closed = $this->createActivity($owner, [
            'registration_starts_at' => now()->subDays(2),
            'registration_ends_at' => now()->subDay(),
        ], [$club]);

        foreach ([$notStarted, $closed] as $activity) {
            Livewire::actingAs($member)
                ->test(ActivityRegistration::class, ['activity' => $activity])
                ->assertDontSee("S'inscrire à l'activité", false)
                ->call('register')
                ->assertForbidden();
        }

        $this->assertDatabaseCount('activity_user', 0);
    }

    public function test_un_utilisateur_non_eligible_ne_peut_pas_se_desinscrire(): void
    {
        [, $activity] = $this->makeRegistrationContext();
        $user = User::factory()->create();
        $activity->registeredUsers()->attach($user->id);

        Livewire::actingAs($user)
            ->test(ActivityRegistration::class, ['activity' => $activity])
            ->call('unregister')
            ->assertForbidden();

        $this->assertDatabaseHas('activity_user', [
            'activity_id' => $activity->id,
            'user_id' => $user->id,
        ]);
    }

    /**
     * @return array{0: \App\Models\Club, 1: Activity}
     */
    private function makeRegistrationContext(array $activityAttributes = []): array
    {
        $club = $this->makeClub(['name' => 'Club '.uniqid()]);
        $owner = User::factory()->create();
        $activity = $this->createActivity($owner, $activityAttributes, [$club]);

        return [$club, $activity];
    }
}
