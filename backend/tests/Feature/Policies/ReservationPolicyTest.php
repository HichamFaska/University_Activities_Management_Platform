<?php

namespace Tests\Feature\Policies;

use App\Enums\ActivityStatus;
use App\Enums\ReservationStatus;
use App\Enums\RolePermission;
use App\Models\Activity;
use App\Models\Permission;
use App\Models\Reservation;
use App\Models\Role;
use App\Models\User;
use App\Policies\ReservationPolicy;
use App\Services\Authorization\Role\RolePermissionCacheService;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class ReservationPolicyTest extends TestCase {

    use LazilyRefreshDatabase;

    private ReservationPolicy $policy;

    protected function setUp(): void {
        parent::setUp();

        $this->policy = new ReservationPolicy();
    }

    public function test_les_permissions_controlent_les_actions_sur_les_reservations(): void
    {
        $other = User::factory()->create();
        $reservation = $this->makeReservation($other, ReservationStatus::PENDING);

        $unauthorized = User::factory()->create();
        $this->assertFalse($this->policy->viewAny($unauthorized));
        $this->assertFalse($this->policy->view($unauthorized, $reservation));
        $this->assertFalse($this->policy->create($unauthorized));
        $this->assertFalse($this->policy->update($unauthorized, $reservation));
        $this->assertFalse($this->policy->cancel($unauthorized, $reservation));
        $this->assertFalse($this->policy->approve($unauthorized, $reservation));
        $this->assertFalse($this->policy->reject($unauthorized, $reservation));

        $authorized = $this->userWithPermissions(
            RolePermission::RESERVATIONS_VIEW,
            RolePermission::RESERVATIONS_CREATE,
            RolePermission::RESERVATIONS_UPDATE,
            RolePermission::RESERVATIONS_CANCEL,
            RolePermission::RESERVATIONS_APPROVE,
            RolePermission::RESERVATIONS_REJECT,
        );

        $this->assertTrue($this->policy->viewAny($authorized));
        $this->assertTrue($this->policy->view($authorized, $reservation));
        $this->assertTrue($this->policy->create($authorized));
        $this->assertTrue($this->policy->update($authorized, $reservation));
        $this->assertTrue($this->policy->cancel($authorized, $reservation));
        $this->assertTrue($this->policy->approve($authorized, $reservation));
        $this->assertTrue($this->policy->reject($authorized, $reservation));
    }

    public function test_le_demandeur_gere_seulement_sa_reservation_en_attente(): void
    {
        $requester = $this->userWithPermissions(
            RolePermission::RESERVATIONS_VIEW,
            RolePermission::RESERVATIONS_CREATE,
            RolePermission::RESERVATIONS_UPDATE,
            RolePermission::RESERVATIONS_CANCEL,
        );
        $other = User::factory()->create();

        $ownPending = $this->makeReservation($requester, ReservationStatus::PENDING);
        $ownApproved = $this->makeReservation($requester, ReservationStatus::APPROVED);
        $otherPending = $this->makeReservation($other, ReservationStatus::PENDING);

        $this->assertTrue($this->policy->view($requester, $ownPending));
        $this->assertFalse($this->policy->view($requester, $otherPending));

        $this->assertTrue($this->policy->update($requester, $ownPending));
        $this->assertFalse($this->policy->update($requester, $ownApproved));

        $this->assertTrue($this->policy->cancel($requester, $ownPending));
        $this->assertTrue($this->policy->cancel($requester, $ownApproved));

        $this->assertFalse($this->policy->approve($requester, $ownPending));
        $this->assertFalse($this->policy->reject($requester, $ownPending));
    }

    public function test_le_createur_peut_annuler_sa_reservation_approuvee_sans_permission(): void
    {
        $requester = User::factory()->create();
        $ownApproved = $this->makeReservation($requester, ReservationStatus::APPROVED);

        $this->assertTrue($this->policy->cancel($requester, $ownApproved));
        $this->assertFalse($this->policy->update($requester, $ownApproved));
    }

    public function test_le_valideur_traite_les_reservations_en_attente(): void
    {
        $approver = $this->userWithPermissions(
            RolePermission::RESERVATIONS_VIEW,
            RolePermission::RESERVATIONS_APPROVE,
            RolePermission::RESERVATIONS_REJECT,
        );
        $other = User::factory()->create();

        $pending = $this->makeReservation($other, ReservationStatus::PENDING);
        $approved = $this->makeReservation($other, ReservationStatus::APPROVED);

        $this->assertTrue($this->policy->view($approver, $pending));
        $this->assertTrue($this->policy->approve($approver, $pending));
        $this->assertTrue($this->policy->reject($approver, $pending));

        $this->assertFalse($this->policy->approve($approver, $approved));
        $this->assertFalse($this->policy->reject($approver, $approved));

        $this->assertTrue($this->policy->cancel($approver, $pending));
        $this->assertTrue($this->policy->cancel($approver, $approved));

        $this->assertFalse($this->policy->create($approver));
    }

    public function test_une_reservation_approuvee_est_visible_par_les_lecteurs(): void
    {
        $viewer = $this->userWithPermissions(RolePermission::RESERVATIONS_VIEW);
        $other = User::factory()->create();

        $pending = $this->makeReservation($other, ReservationStatus::PENDING);
        $approved = $this->makeReservation($other, ReservationStatus::APPROVED);

        $this->assertTrue($this->policy->viewAny($viewer));
        $this->assertFalse($this->policy->view($viewer, $pending));
        $this->assertTrue($this->policy->view($viewer, $approved));
    }

    public function test_la_reservation_ne_peut_etre_validee_qu_apres_l_approbation_de_l_activite(): void
    {
        $approver = $this->userWithPermissions(
            RolePermission::RESERVATIONS_VIEW,
            RolePermission::RESERVATIONS_APPROVE,
            RolePermission::RESERVATIONS_REJECT,
        );
        $other = User::factory()->create();

        $pendingActivityReservation = $this->makeReservation(
            $other,
            ReservationStatus::PENDING,
            ActivityStatus::PENDING,
        );
        $rejectedActivityReservation = $this->makeReservation(
            $other,
            ReservationStatus::PENDING,
            ActivityStatus::REJECTED,
        );
        $validatedActivityReservation = $this->makeReservation(
            $other,
            ReservationStatus::PENDING,
            ActivityStatus::VALIDATED,
        );

        foreach ([$pendingActivityReservation, $rejectedActivityReservation] as $reservation) {
            $this->assertFalse($this->policy->view($approver, $reservation));
            $this->assertFalse($this->policy->approve($approver, $reservation));
            $this->assertFalse($this->policy->reject($approver, $reservation));
            $this->assertFalse($this->policy->update($approver, $reservation));
        }

        $this->assertTrue($this->policy->view($approver, $validatedActivityReservation));
        $this->assertTrue($this->policy->approve($approver, $validatedActivityReservation));
        $this->assertTrue($this->policy->reject($approver, $validatedActivityReservation));
        $this->assertTrue($this->policy->update($approver, $validatedActivityReservation));
    }

    public function test_un_utilisateur_ne_peut_demander_un_emplacement_que_pour_ses_propres_activites(): void
    {
        $owner = $this->userWithPermissions(RolePermission::RESERVATIONS_CREATE);
        $other = $this->userWithPermissions(RolePermission::RESERVATIONS_CREATE);
        $activity = Activity::create([
            'title' => 'Activite '.uniqid(),
            'start_at' => now(),
            'user_id' => $owner->id,
        ]);

        $this->assertTrue($this->policy->create($owner, $activity));
        $this->assertFalse($this->policy->create($other, $activity));
    }

    private function makeReservation(
        User $requester,
        ReservationStatus $status,
        ActivityStatus $activityStatus = ActivityStatus::VALIDATED,
    ): Reservation {
        $activity = Activity::create([
            'title' => 'Activité '.uniqid(),
            'start_at' => '2027-01-02 10:00:00',
            'status' => $activityStatus,
        ]);

        return new Reservation([
            'activity_id' => $activity->id,
            'requested_by' => $requester->id,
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
