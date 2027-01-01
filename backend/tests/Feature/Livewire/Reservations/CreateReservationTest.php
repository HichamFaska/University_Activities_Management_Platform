<?php

namespace Tests\Feature\Livewire\Reservations;

use App\Enums\ReservationStatus;
use App\Enums\RolePermission;
use App\Enums\SalleType;
use App\Livewire\Reservations\CreateReservation;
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

class CreateReservationTest extends TestCase {

    use LazilyRefreshDatabase;

    protected function setUp(): void {
        parent::setUp();

        $this->withoutVite();
    }

    public function test_un_utilisateur_autorise_peut_creer_une_reservation(): void
    {
        $user = $this->userWithPermissions(RolePermission::RESERVATIONS_CREATE);
        $activity = $this->createActivity($user);
        $salle = $this->createSalle();

        Livewire::actingAs($user)
            ->test(CreateReservation::class)
            ->set('form.activity_id', (string) $activity->id)
            ->set('form.salle_id', (string) $salle->id)
            ->set('form.motif', 'Réunion hebdomadaire')
            ->set('form.start_at', '2026-12-31T10:00')
            ->set('form.end_at', '2026-12-31T12:00')
            ->call('save')
            ->assertHasNoErrors()
            ->assertRedirect(route('activities.show', $activity));

        $this->assertDatabaseHas('reservations', [
            'activity_id' => $activity->id,
            'salle_id' => $salle->id,
            'requested_by' => $user->id,
            'motif' => 'Réunion hebdomadaire',
            'status' => ReservationStatus::PENDING->value,
        ]);
    }

    public function test_l_activite_de_la_route_preselectionne_le_champ(): void
    {
        $user = $this->userWithPermissions(RolePermission::RESERVATIONS_CREATE);
        $activity = $this->createActivity($user);

        Livewire::actingAs($user)
            ->test(CreateReservation::class, ['activity' => $activity])
            ->assertSet('form.activity_id', (string) $activity->id);
    }

    public function test_un_utilisateur_sans_permission_ne_peut_pas_creer_de_reservation(): void
    {
        $user = User::factory()->create();

        Livewire::actingAs($user)
            ->test(CreateReservation::class)
            ->assertForbidden();
    }

    public function test_une_reservation_en_conflit_est_refusee(): void
    {
        $user = $this->userWithPermissions(RolePermission::RESERVATIONS_CREATE);
        $activity = $this->createActivity($user);
        $salle = $this->createSalle();

        Reservation::create([
            'salle_id' => $salle->id,
            'activity_id' => $activity->id,
            'requested_by' => $user->id,
            'start_at' => '2026-12-31 09:00:00',
            'end_at' => '2026-12-31 11:00:00',
            'status' => ReservationStatus::APPROVED,
        ]);

        Livewire::actingAs($user)
            ->test(CreateReservation::class)
            ->set('form.activity_id', (string) $activity->id)
            ->set('form.salle_id', (string) $salle->id)
            ->set('form.start_at', '2026-12-31T10:00')
            ->set('form.end_at', '2026-12-31T12:00')
            ->call('save')
            ->assertHasErrors('form.start_at');

        $this->assertDatabaseCount('reservations', 1);
    }

    public function test_la_date_de_fin_doit_etre_apres_la_date_de_debut(): void
    {
        $user = $this->userWithPermissions(RolePermission::RESERVATIONS_CREATE);
        $activity = $this->createActivity($user);
        $salle = $this->createSalle();

        Livewire::actingAs($user)
            ->test(CreateReservation::class)
            ->set('form.activity_id', (string) $activity->id)
            ->set('form.salle_id', (string) $salle->id)
            ->set('form.start_at', '2026-12-31T12:00')
            ->set('form.end_at', '2026-12-31T10:00')
            ->call('save')
            ->assertHasErrors('form.end_at');

        $this->assertDatabaseCount('reservations', 0);
    }

    public function test_une_salle_indisponible_est_refusee(): void
    {
        $user = $this->userWithPermissions(RolePermission::RESERVATIONS_CREATE);
        $activity = $this->createActivity($user);
        $salle = $this->createSalle(false);

        Livewire::actingAs($user)
            ->test(CreateReservation::class)
            ->set('form.activity_id', (string) $activity->id)
            ->set('form.salle_id', (string) $salle->id)
            ->set('form.start_at', '2026-12-31T10:00')
            ->set('form.end_at', '2026-12-31T12:00')
            ->call('save')
            ->assertHasErrors('form.salle_id');

        $this->assertDatabaseCount('reservations', 0);
    }

    private function createActivity(?User $user = null): Activity
    {
        return Activity::create([
            'title' => 'Tournoi inter-clubs',
            'start_at' => '2026-12-31 10:00:00',
            'user_id' => $user?->id,
        ]);
    }

    private function createSalle(bool $available = true): Salle
    {
        return Salle::create([
            'name' => 'Amphithéâtre 1',
            'type' => SalleType::AMPHI,
            'is_available' => $available,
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
