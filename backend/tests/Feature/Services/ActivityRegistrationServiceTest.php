<?php

namespace Tests\Feature\Services;

use App\Models\Filiere;
use App\Models\Student;
use App\Models\User;
use App\Services\ActivityRegistrationService;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Support\Carbon;
use Tests\Concerns\InteractsWithActivityRegistration;
use Tests\TestCase;

class ActivityRegistrationServiceTest extends TestCase {

    use InteractsWithActivityRegistration;
    use LazilyRefreshDatabase;

    private ActivityRegistrationService $registrationService;

    protected function setUp(): void {
        parent::setUp();

        $this->registrationService = app(ActivityRegistrationService::class);
    }

    protected function tearDown(): void {
        Carbon::setTestNow();

        parent::tearDown();
    }

    public function test_un_utilisateur_peut_s_inscrire_a_une_activite_ouverte(): void
    {
        $club = $this->makeClub(['name' => 'Club organisateur']);
        $activity = $this->createActivity(User::factory()->create(), [], [$club]);
        $user = User::factory()->create();

        $result = $this->registrationService->register($activity, $user);

        $this->assertTrue($result);
        $this->assertDatabaseHas('activity_user', [
            'activity_id' => $activity->id,
            'user_id' => $user->id,
        ]);
        $this->assertTrue($activity->registeredUsers()->where('user_id', $user->id)->exists());
    }

    public function test_un_utilisateur_deja_inscrit_ne_peut_pas_s_inscrire_une_deuxieme_fois(): void
    {
        $activity = $this->createActivity(User::factory()->create());
        $user = User::factory()->create();

        $this->assertTrue($this->registrationService->register($activity, $user));
        $this->assertFalse($this->registrationService->register($activity, $user));

        $this->assertSame(1, $activity->registeredUsers()->where('user_id', $user->id)->count());
    }

    public function test_l_inscription_echoue_avant_l_ouverture_des_inscriptions(): void
    {
        $activity = $this->createActivity(User::factory()->create(), [
            'registration_starts_at' => now()->addDay(),
            'registration_ends_at' => now()->addDays(2),
        ]);
        $user = User::factory()->create();

        $this->assertFalse($this->registrationService->register($activity, $user));
        $this->assertDatabaseMissing('activity_user', [
            'activity_id' => $activity->id,
            'user_id' => $user->id,
        ]);
    }

    public function test_l_inscription_echoue_apres_la_cloture_des_inscriptions(): void
    {
        $activity = $this->createActivity(User::factory()->create(), [
            'registration_starts_at' => now()->subDays(2),
            'registration_ends_at' => now()->subDay(),
        ]);
        $user = User::factory()->create();

        $this->assertFalse($this->registrationService->register($activity, $user));
        $this->assertDatabaseMissing('activity_user', [
            'activity_id' => $activity->id,
            'user_id' => $user->id,
        ]);
    }

    public function test_l_inscription_est_autorisee_sans_dates_limites(): void
    {
        $activity = $this->createActivity(User::factory()->create(), [
            'registration_starts_at' => null,
            'registration_ends_at' => null,
        ]);
        $user = User::factory()->create();

        $this->assertTrue($this->registrationService->register($activity, $user));
    }

    public function test_l_inscription_echoue_quand_la_capacite_est_atteinte(): void
    {
        $activity = $this->createActivity(User::factory()->create(), ['capacity' => 2]);
        $first = User::factory()->create();
        $second = User::factory()->create();
        $third = User::factory()->create();

        $this->assertTrue($this->registrationService->register($activity, $first));
        $this->assertTrue($this->registrationService->register($activity, $second));
        $this->assertFalse($this->registrationService->register($activity, $third));

        $this->assertSame(2, $activity->registeredUsers()->count());
        $this->assertDatabaseMissing('activity_user', [
            'activity_id' => $activity->id,
            'user_id' => $third->id,
        ]);
    }

    public function test_la_capacite_est_illimitee_quand_elle_est_nulle(): void
    {
        $activity = $this->createActivity(User::factory()->create(), ['capacity' => null]);

        foreach (range(1, 5) as $index) {
            $this->assertTrue(
                $this->registrationService->register($activity, User::factory()->create()),
                "Inscription numéro {$index}"
            );
        }

        $this->assertSame(5, $activity->registeredUsers()->count());
    }

    public function test_un_utilisateur_peut_se_desinscrire_d_une_activite(): void
    {
        $activity = $this->createActivity(User::factory()->create());
        $user = User::factory()->create();

        $this->registrationService->register($activity, $user);

        $this->assertTrue($this->registrationService->unregister($activity, $user));
        $this->assertDatabaseMissing('activity_user', [
            'activity_id' => $activity->id,
            'user_id' => $user->id,
        ]);
    }

    public function test_la_desinscription_echoue_si_l_utilisateur_n_est_pas_inscrit(): void
    {
        $activity = $this->createActivity(User::factory()->create());
        $user = User::factory()->create();

        $this->assertFalse($this->registrationService->unregister($activity, $user));
    }

    public function test_la_desinscription_retire_une_seule_fois_l_inscription(): void
    {
        $activity = $this->createActivity(User::factory()->create());
        $user = User::factory()->create();

        $this->registrationService->register($activity, $user);

        $this->assertTrue($this->registrationService->unregister($activity, $user));
        $this->assertFalse($this->registrationService->unregister($activity, $user));
    }

    public function test_is_registered_distingue_les_inscrits_des_non_inscrits(): void
    {
        $activity = $this->createActivity(User::factory()->create());
        $registered = User::factory()->create();
        $notRegistered = User::factory()->create();

        $this->registrationService->register($activity, $registered);

        $this->assertTrue($this->registrationService->isRegistered($activity, $registered));
        $this->assertFalse($this->registrationService->isRegistered($activity, $notRegistered));
    }

    public function test_les_participants_sont_retournes_du_plus_recent_au_plus_ancien(): void
    {
        Carbon::setTestNow('2026-12-29 10:00:00');

        $activity = $this->createActivity(User::factory()->create());
        $first = User::factory()->create();
        $second = User::factory()->create();
        $third = User::factory()->create();

        $this->registrationService->register($activity, $first);

        Carbon::setTestNow('2026-12-29 10:05:00');
        $this->registrationService->register($activity, $second);

        Carbon::setTestNow('2026-12-29 10:10:00');
        $this->registrationService->register($activity, $third);

        $participants = $this->registrationService->getParticipants($activity);

        $this->assertSame(
            [$third->id, $second->id, $first->id],
            $participants->getCollection()->pluck('id')->all()
        );
    }

    public function test_les_participants_sont_pagines(): void
    {
        $activity = $this->createActivity(User::factory()->create());

        foreach (range(1, 12) as $index) {
            $this->registrationService->register($activity, User::factory()->create());
        }

        $participants = $this->registrationService->getParticipants($activity, [], 10);

        $this->assertSame(12, $participants->total());
        $this->assertSame(10, $participants->count());
        $this->assertSame(10, $participants->perPage());
        $this->assertSame(2, $participants->lastPage());
    }

    public function test_les_participants_peuvent_etre_filtres_par_recherche(): void
    {
        $activity = $this->createActivity(User::factory()->create());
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

        $this->registrationService->register($activity, $salma);
        $this->registrationService->register($activity, $omar);

        $byName = $this->registrationService->getParticipants($activity, ['search' => 'Salma']);
        $byEmail = $this->registrationService->getParticipants($activity, ['search' => 'omar@']);

        $this->assertSame([$salma->id], $byName->getCollection()->pluck('id')->all());
        $this->assertSame([$omar->id], $byEmail->getCollection()->pluck('id')->all());
    }

    public function test_les_participants_chargent_uniquement_le_student_et_la_filiere(): void
    {
        $activity = $this->createActivity(User::factory()->create());
        $filiere = Filiere::create([
            'code' => 'GI',
            'name' => 'Génie Informatique',
        ]);

        $student = User::factory()->create();
        Student::create([
            'user_id' => $student->id,
            'filiere_id' => $filiere->id,
        ]);

        $nonStudent = User::factory()->create();

        $this->registrationService->register($activity, $student);
        $this->registrationService->register($activity, $nonStudent);

        $participants = $this->registrationService->getParticipants($activity);

        $loadedStudent = $participants->getCollection()->firstWhere('id', $student->id);
        $loadedNonStudent = $participants->getCollection()->firstWhere('id', $nonStudent->id);

        $this->assertTrue($loadedStudent->relationLoaded('student'));
        $this->assertNotNull($loadedStudent->student);
        $this->assertTrue($loadedStudent->student->relationLoaded('filiere'));
        $this->assertSame('Génie Informatique', $loadedStudent->student->filiere->name);
        $this->assertFalse($loadedStudent->relationLoaded('role'));

        $this->assertTrue($loadedNonStudent->relationLoaded('student'));
        $this->assertNull($loadedNonStudent->student);
    }
}
