<?php

namespace Tests\Feature\Livewire\Activities;

use App\Enums\RolePermission;
use App\Livewire\Activities\ActivityParticipants;
use App\Livewire\Activities\ShowActivity;
use App\Models\Filiere;
use App\Models\Student;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Livewire\Livewire;
use Tests\Concerns\InteractsWithActivityRegistration;
use Tests\TestCase;

class ActivityParticipantsTest extends TestCase {

    use InteractsWithActivityRegistration;
    use LazilyRefreshDatabase;

    protected function setUp(): void {
        parent::setUp();

        $this->withoutVite();
    }

    /*
    |--------------------------------------------------------------------------
    | Accès à la page des participants
    |--------------------------------------------------------------------------
    */

    public function test_les_invites_sont_rediriges_vers_la_connexion(): void
    {
        [, $activity] = $this->makeActivityContext();

        $this->get(route('activities.participants', $activity))
            ->assertRedirect(route('login'));
    }

    public function test_un_utilisateur_sans_permission_ne_peut_pas_voir_les_participants(): void
    {
        [, $activity] = $this->makeActivityContext();
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get(route('activities.participants', $activity))
            ->assertForbidden();
    }

    public function test_le_createur_peut_voir_la_page_des_participants(): void
    {
        [$owner, $activity] = $this->makeActivityContext();

        $this->actingAs($owner)
            ->get(route('activities.participants', $activity))
            ->assertOk()
            ->assertSee($activity->title)
            ->assertSee('Liste des participants inscrits');
    }

    public function test_un_role_avec_la_permission_peut_voir_la_page_des_participants(): void
    {
        [, $activity] = $this->makeActivityContext(includeClub: true);
        $manager = $this->managerWithViewParticipantsPermission();

        $this->actingAs($manager)
            ->get(route('activities.participants', $activity))
            ->assertOk();
    }

    public function test_un_membre_du_bureau_du_club_organisateur_peut_voir_la_page_des_participants(): void
    {
        [$owner, $activity, $club] = $this->makeActivityContext(includeClub: true);
        $position = $this->createPositionWithPermissions(
            'Président',
            [RolePermission::ACTIVITIES_VIEW_PARTICIPANTS]
        );
        $president = User::factory()->create();
        $this->addMember($club, $president);
        $this->giveMandate($club, $president, $position);

        $this->actingAs($president)
            ->get(route('activities.participants', $activity))
            ->assertOk();
    }

    public function test_un_membre_du_bureau_d_un_autre_club_ne_peut_pas_voir_la_page_des_participants(): void
    {
        [, $activity] = $this->makeActivityContext(includeClub: true);
        $otherClub = $this->makeClub(['name' => 'Autre club']);
        $position = $this->createPositionWithPermissions(
            'Président',
            [RolePermission::ACTIVITIES_VIEW_PARTICIPANTS]
        );
        $president = User::factory()->create();
        $this->addMember($otherClub, $president);
        $this->giveMandate($otherClub, $president, $position);

        $this->actingAs($president)
            ->get(route('activities.participants', $activity))
            ->assertForbidden();
    }

    /*
    |--------------------------------------------------------------------------
    | Contenu de la page des participants
    |--------------------------------------------------------------------------
    */

    public function test_la_page_liste_les_participants_avec_leurs_informations(): void
    {
        [$owner, $activity] = $this->makeActivityContext();
        $filiere = Filiere::create([
            'code' => 'GI',
            'name' => 'Génie Informatique',
        ]);

        $participant = User::factory()->create([
            'first_name' => 'Salma',
            'last_name' => 'El Idrissi',
            'email' => 'salma.elidrissi@example.com',
        ]);
        Student::create([
            'user_id' => $participant->id,
            'filiere_id' => $filiere->id,
        ]);

        $nonStudent = User::factory()->create([
            'first_name' => 'Omar',
            'last_name' => 'Benali',
            'email' => 'omar.benali@example.com',
        ]);

        $activity->registeredUsers()->attach([$participant->id, $nonStudent->id]);

        $this->actingAs($owner)
            ->get(route('activities.participants', $activity))
            ->assertOk()
            ->assertSee('2 participants')
            ->assertSee('Salma El Idrissi')
            ->assertSee('salma.elidrissi@example.com')
            ->assertSee('Génie Informatique')
            ->assertSee('Omar Benali')
            ->assertSee('omar.benali@example.com')
            ->assertSee('N/A')
            ->assertSeeHtml('href="'.route('users.show', $participant).'"')
            ->assertSee('Présentation')
            ->assertSee('Participants')
            ->assertSeeHtml('href="'.route('activities.show', $activity).'"');
    }

    public function test_la_page_affiche_un_etat_vide_sans_participant(): void
    {
        [$owner, $activity] = $this->makeActivityContext();

        $this->actingAs($owner)
            ->get(route('activities.participants', $activity))
            ->assertOk()
            ->assertSee('0 participant')
            ->assertSee('Aucun participant inscrit pour le moment.');
    }

    public function test_la_page_pagine_les_participants_par_dix(): void
    {
        [$owner, $activity] = $this->makeActivityContext();

        foreach (range(1, 12) as $index) {
            $activity->registeredUsers()->attach(User::factory()->create()->id);
        }

        Livewire::actingAs($owner)
            ->test(ActivityParticipants::class, ['activity' => $activity])
            ->assertViewHas('participants', fn ($participants): bool => $participants->total() === 12
                && $participants->count() === 10
                && $participants->perPage() === 10
                && $participants->lastPage() === 2)
            ->assertSee('12 participants');
    }

    public function test_la_page_permet_de_rechercher_un_participant(): void
    {
        [$owner, $activity] = $this->makeActivityContext();

        $salma = User::factory()->create([
            'first_name' => 'Salma',
            'last_name' => 'El Idrissi',
            'email' => 'salma@example.com',
        ]);
        $omar = User::factory()->create([
            'first_name' => 'Omar',
            'last_name' => 'Benali',
            'email' => 'omar@example.com',
        ]);

        $activity->registeredUsers()->attach([$salma->id, $omar->id]);

        Livewire::actingAs($owner)
            ->test(ActivityParticipants::class, ['activity' => $activity])
            ->assertSee('Recherche')
            ->assertSee('Salma El Idrissi')
            ->assertSee('Omar Benali')
            ->set('search', 'Salma')
            ->assertSee('Salma El Idrissi')
            ->assertDontSee('Omar Benali')
            ->set('search', 'introuvable')
            ->assertSee('Aucun participant trouvé');
    }

    public function test_l_acteur_sans_permission_ne_peut_pas_charger_le_composant(): void
    {
        [, $activity] = $this->makeActivityContext();
        $user = User::factory()->create();

        Livewire::actingAs($user)
            ->test(ActivityParticipants::class, ['activity' => $activity])
            ->assertForbidden();
    }

    /*
    |--------------------------------------------------------------------------
    | Onglets et inscription sur la page de l'activité
    |--------------------------------------------------------------------------
    */

    public function test_la_page_de_l_activite_affiche_l_onglet_participants_au_createur(): void
    {
        [$owner, $activity] = $this->makeActivityContext();

        Livewire::actingAs($owner)
            ->test(ShowActivity::class, ['activity' => $activity])
            ->assertSee('Présentation')
            ->assertSee('Participants')
            ->assertSeeHtml('href="'.route('activities.participants', $activity).'"');
    }

    public function test_l_onglet_participants_est_affiche_avec_la_permission(): void
    {
        [, $activity] = $this->makeActivityContext(includeClub: true);
        $manager = $this->createUserWithPermissions([
            RolePermission::ACTIVITIES_VIEW,
            RolePermission::ACTIVITIES_VIEW_PARTICIPANTS,
        ]);

        Livewire::actingAs($manager)
            ->test(ShowActivity::class, ['activity' => $activity])
            ->assertSee('Présentation')
            ->assertSeeHtml('href="'.route('activities.participants', $activity).'"');
    }

    public function test_l_onglet_participants_est_masque_sans_la_permission(): void
    {
        [, $activity] = $this->makeActivityContext();
        $viewer = $this->createUserWithPermissions([RolePermission::ACTIVITIES_VIEW]);

        Livewire::actingAs($viewer)
            ->test(ShowActivity::class, ['activity' => $activity])
            ->assertSee('Présentation')
            ->assertDontSeeHtml('href="'.route('activities.participants', $activity).'"');
    }

    public function test_la_page_de_l_activite_affiche_le_bouton_d_inscription_aux_membres_eligibles(): void
    {
        [$owner, $activity, $club] = $this->makeActivityContext(includeClub: true);
        $member = $this->createUserWithPermissions([
            RolePermission::ACTIVITIES_VIEW,
            RolePermission::ACTIVITIES_PARTICIPATE,
        ]);
        $this->addMember($club, $member);

        Livewire::actingAs($member)
            ->test(ShowActivity::class, ['activity' => $activity])
            ->assertSee("S'inscrire à l'activité", false);
    }

    public function test_la_page_de_l_activite_masque_le_bouton_d_inscription_aux_utilisateurs_non_eligibles(): void
    {
        [, $activity, $club] = $this->makeActivityContext(includeClub: true);
        $viewer = $this->createUserWithPermissions([RolePermission::ACTIVITIES_VIEW]);
        $memberWithMandate = $this->createUserWithPermissions([
            RolePermission::ACTIVITIES_VIEW,
            RolePermission::ACTIVITIES_PARTICIPATE,
        ]);
        $this->addMember($club, $memberWithMandate);
        $position = $this->createPositionWithPermissions('Président', []);
        $this->giveMandate($club, $memberWithMandate, $position);

        foreach ([$viewer, $memberWithMandate] as $user) {
            Livewire::actingAs($user)
                ->test(ShowActivity::class, ['activity' => $activity])
                ->assertDontSee("S'inscrire à l'activité", false);
        }
    }

    /**
     * @return array{0: User, 1: \App\Models\Activity, 2?: \App\Models\Club}
     */
    private function makeActivityContext(bool $includeClub = false): array
    {
        $owner = User::factory()->create();

        if (! $includeClub) {
            return [$owner, $this->createActivity($owner)];
        }

        $club = $this->makeClub(['name' => 'Club '.uniqid()]);

        return [$owner, $this->createActivity($owner, [], [$club]), $club];
    }
}
