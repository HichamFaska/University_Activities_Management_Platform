<?php

namespace Tests\Feature\Livewire\Reservations;

use App\Enums\ActivityStatus;
use App\Enums\ReservationStatus;
use App\Enums\RolePermission;
use App\Enums\SalleType;
use App\Livewire\Reservations\CancelReservation;
use App\Livewire\Reservations\EditReservation;
use App\Livewire\Reservations\IndexReservation;
use App\Livewire\Reservations\IndexReservationValidation;
use App\Models\Activity;
use App\Models\Permission;
use App\Models\Reservation;
use App\Models\Role;
use App\Models\Salle;
use App\Models\User;
use App\Services\Authorization\Role\RolePermissionCacheService;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class ReservationManagementTest extends TestCase {

    use LazilyRefreshDatabase;

    protected function setUp(): void {
        parent::setUp();

        $this->withoutVite();
    }

    public function test_le_demandeur_peut_modifier_sa_reservation_en_attente(): void
    {
        $user = $this->userWithPermissions(
            RolePermission::RESERVATIONS_UPDATE,
            RolePermission::RESERVATIONS_CANCEL,
        );
        $activity = $this->createActivity();
        $salle = $this->createSalle();
        $newSalle = $this->createSalle('Amphithéâtre 2');
        $reservation = $this->createReservation($user, $activity, $salle);

        Livewire::actingAs($user)
            ->test(EditReservation::class, ['reservation' => $reservation])
            ->set('form.salle_id', (string) $newSalle->id)
            ->set('form.motif', 'Nouveau motif')
            ->set('form.start_at', '2027-01-02T10:00')
            ->set('form.end_at', '2027-01-02T12:00')
            ->call('save')
            ->assertHasNoErrors()
            ->assertRedirect(route('activities.show', $activity));

        $this->assertDatabaseHas('reservations', [
            'id' => $reservation->id,
            'salle_id' => $newSalle->id,
            'motif' => 'Nouveau motif',
        ]);
    }

    public function test_un_utilisateur_sans_permission_ne_peut_pas_modifier_une_reservation(): void
    {
        $owner = User::factory()->create();
        $other = User::factory()->create();
        $activity = $this->createActivity();
        $salle = $this->createSalle();
        $reservation = $this->createReservation($owner, $activity, $salle);

        Livewire::actingAs($other)
            ->test(EditReservation::class, ['reservation' => $reservation])
            ->assertForbidden();
    }

    public function test_le_demandeur_peut_annuler_sa_reservation_en_attente(): void
    {
        $user = $this->userWithPermissions(RolePermission::RESERVATIONS_CANCEL);
        $activity = $this->createActivity();
        $salle = $this->createSalle();
        $reservation = $this->createReservation($user, $activity, $salle);

        Livewire::actingAs($user)
            ->test(CancelReservation::class, ['reservation' => $reservation])
            ->call('cancel')
            ->assertRedirect(route('activities.show', $activity));

        $this->assertDatabaseHas('reservations', [
            'id' => $reservation->id,
            'status' => ReservationStatus::CANCELLED->value,
        ]);
    }

    public function test_le_createur_peut_annuler_sa_reservation_approuvee(): void
    {
        $user = User::factory()->create();
        $activity = $this->createActivity(ActivityStatus::VALIDATED);
        $salle = $this->createSalle();
        $reservation = $this->createReservation(
            $user,
            $activity,
            $salle,
            ReservationStatus::APPROVED,
        );

        Livewire::actingAs($user)
            ->test(CancelReservation::class, ['reservation' => $reservation])
            ->call('cancel')
            ->assertRedirect(route('activities.show', $activity));

        $this->assertDatabaseHas('reservations', [
            'id' => $reservation->id,
            'status' => ReservationStatus::CANCELLED->value,
        ]);
    }

    public function test_un_utilisateur_sans_permission_ne_peut_pas_annuler_une_reservation(): void
    {
        $owner = User::factory()->create();
        $other = User::factory()->create();
        $activity = $this->createActivity();
        $salle = $this->createSalle();
        $reservation = $this->createReservation($owner, $activity, $salle);

        Livewire::actingAs($other)
            ->test(CancelReservation::class, ['reservation' => $reservation])
            ->call('cancel')
            ->assertForbidden();

        $this->assertDatabaseHas('reservations', [
            'id' => $reservation->id,
            'status' => ReservationStatus::PENDING->value,
        ]);
    }

    public function test_la_page_affiche_uniquement_les_reservations_approuvees(): void
    {
        $user = $this->userWithPermissions(RolePermission::RESERVATIONS_VIEW);
        $activity = $this->createActivity();
        $salle = $this->createSalle();
        $approved = $this->createReservation(
            $user,
            $activity,
            $salle,
            ReservationStatus::APPROVED,
            'Réunion approuvée'
        );
        $pending = $this->createReservation(
            $user,
            $activity,
            $salle,
            ReservationStatus::PENDING,
            'Réunion en attente'
        );

        Livewire::actingAs($user)
            ->test(IndexReservation::class)
            ->assertSee($approved->motif)
            ->assertDontSee($pending->motif);
    }

    public function test_la_page_ignore_les_reservations_dont_l_activite_est_supprimee(): void
    {
        $user = $this->userWithPermissions(RolePermission::RESERVATIONS_VIEW);
        $activity = $this->createActivity(ActivityStatus::VALIDATED);
        $salle = $this->createSalle();
        $reservation = $this->createReservation(
            $user,
            $activity,
            $salle,
            ReservationStatus::APPROVED,
            'Réservation orpheline',
        );

        $activity->delete();

        Livewire::actingAs($user)
            ->test(IndexReservation::class)
            ->assertOk()
            ->assertDontSee($reservation->motif);
    }

    public function test_la_page_de_validation_affiche_les_reservations_en_attente_d_activite_validee(): void
    {
        $validator = $this->userWithPermissions(
            RolePermission::RESERVATIONS_APPROVE,
            RolePermission::RESERVATIONS_REJECT,
        );
        $requester = $this->userWithPermissions(RolePermission::RESERVATIONS_CREATE);
        $validatedActivity = $this->createActivity(ActivityStatus::VALIDATED);
        $pendingActivity = $this->createActivity(ActivityStatus::PENDING);
        $salle = $this->createSalle();
        $otherSalle = $this->createSalle('Amphithéâtre 2');

        $toValidate = $this->createReservation(
            $requester,
            $validatedActivity,
            $salle,
            ReservationStatus::PENDING,
            'Réservation à valider'
        );
        $this->createReservation(
            $requester,
            $validatedActivity,
            $salle,
            ReservationStatus::APPROVED,
            'Réservation approuvée'
        );
        $this->createReservation(
            $requester,
            $pendingActivity,
            $otherSalle,
            ReservationStatus::PENDING,
            'Réservation activité en attente'
        );

        Livewire::actingAs($validator)
            ->test(IndexReservationValidation::class)
            ->assertSee($toValidate->salle->name)
            ->assertSee($toValidate->activity->title)
            ->assertSee($toValidate->motif)
            ->assertDontSee('Réservation approuvée')
            ->assertDontSee('Réservation activité en attente');
    }

    public function test_un_utilisateur_sans_permission_ne_peut_pas_acceder_aux_validations_de_reservations(): void
    {
        $user = $this->userWithPermissions(RolePermission::RESERVATIONS_VIEW);

        Livewire::actingAs($user)
            ->test(IndexReservationValidation::class)
            ->assertForbidden();
    }

    private function createActivity(ActivityStatus $status = ActivityStatus::PENDING): Activity
    {
        return Activity::create([
            'title' => 'Tournoi inter-clubs '.uniqid(),
            'start_at' => '2027-01-02 10:00:00',
            'status' => $status,
        ]);
    }

    private function createSalle(string $name = 'Amphithéâtre 1'): Salle
    {
        return Salle::create([
            'name' => $name,
            'type' => SalleType::AMPHI,
            'is_available' => true,
        ]);
    }

    private function createReservation(
        User $user,
        Activity $activity,
        Salle $salle,
        ReservationStatus $status = ReservationStatus::PENDING,
        string $motif = 'Réunion hebdomadaire'
    ): Reservation
    {
        return Reservation::create([
            'salle_id' => $salle->id,
            'activity_id' => $activity->id,
            'requested_by' => $user->id,
            'motif' => $motif,
            'start_at' => '2027-01-02 10:00:00',
            'end_at' => '2027-01-02 12:00:00',
            'status' => $status,
        ]);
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
