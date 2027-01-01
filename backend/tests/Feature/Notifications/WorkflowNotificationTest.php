<?php

namespace Tests\Feature\Notifications;

use App\Enums\ActivityStatus;
use App\Enums\ReservationStatus;
use App\Enums\RolePermission;
use App\Enums\SalleType;
use App\Models\Activity;
use App\Models\Permission;
use App\Models\Reservation;
use App\Models\Role;
use App\Models\Salle;
use App\Models\User;
use App\Notifications\WorkflowNotification;
use App\Services\ActivityService;
use App\Services\Authorization\Role\RolePermissionCacheService;
use App\Services\ReservationService;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class WorkflowNotificationTest extends TestCase {

    use LazilyRefreshDatabase;

    public function test_soumettre_une_activite_notifie_les_valideurs(): void
    {
        Notification::fake();

        $owner = User::factory()->create();
        $validator = $this->userWithPermissions(RolePermission::ACTIVITIES_VALIDATE);
        $activity = $this->createActivity($owner, ActivityStatus::DRAFT);

        app(ActivityService::class)->submit($activity);

        Notification::assertSentTo($validator, WorkflowNotification::class, function (WorkflowNotification $notification) use ($validator, $activity) {
            $data = $notification->toDatabase($validator);

            return str_contains($data['message'], $activity->title)
                && $data['url'] === route('activities.show', $activity);
        });

        Notification::assertNotSentTo($owner, WorkflowNotification::class);
    }

    public function test_approuver_une_activite_notifie_le_proprietaire_et_les_valideurs_des_reservations_en_attente(): void
    {
        Notification::fake();

        $owner = User::factory()->create();
        $activityValidator = $this->userWithPermissions(RolePermission::ACTIVITIES_VALIDATE);
        $reservationValidator = $this->userWithPermissions(RolePermission::RESERVATIONS_APPROVE);
        $activity = $this->createActivity($owner, ActivityStatus::PENDING);

        $this->createReservation($owner, $activity, ReservationStatus::PENDING);

        app(ActivityService::class)->approve($activity, $activityValidator, 'Activité conforme');

        Notification::assertSentTo($owner, WorkflowNotification::class, function (WorkflowNotification $notification) use ($owner, $activity) {
            $data = $notification->toDatabase($owner);

            return str_contains($data['message'], 'approuvée')
                && str_contains($data['message'], $activity->title);
        });

        Notification::assertSentTo($reservationValidator, WorkflowNotification::class, function (WorkflowNotification $notification) use ($reservationValidator) {
            $data = $notification->toDatabase($reservationValidator);

            return str_contains($data['message'], 'réservation')
                && $data['url'] === route('reservations.validations');
        });
    }

    public function test_rejeter_une_activite_notifie_le_proprietaire(): void
    {
        Notification::fake();

        $owner = User::factory()->create();
        $validator = $this->userWithPermissions(RolePermission::ACTIVITIES_REJECT);
        $activity = $this->createActivity($owner, ActivityStatus::PENDING);

        app(ActivityService::class)->reject($activity, $validator, 'Non conforme');

        Notification::assertSentTo($owner, WorkflowNotification::class, function (WorkflowNotification $notification) use ($owner, $activity) {
            $data = $notification->toDatabase($owner);

            return str_contains($data['message'], 'rejetée')
                && str_contains($data['message'], $activity->title);
        });
    }

    public function test_creer_une_reservation_sur_une_activite_validee_notifie_les_valideurs(): void
    {
        Notification::fake();

        $requester = User::factory()->create();
        $validator = $this->userWithPermissions(RolePermission::RESERVATIONS_APPROVE);
        $activity = $this->createActivity($requester, ActivityStatus::VALIDATED);

        app(ReservationService::class)->create([
            'activity_id' => $activity->id,
            'salle_id' => $this->createSalle()->id,
            'start_at' => Carbon::parse('2027-01-02 10:00:00'),
            'end_at' => Carbon::parse('2027-01-02 12:00:00'),
        ], $requester);

        Notification::assertSentTo($validator, WorkflowNotification::class, function (WorkflowNotification $notification) use ($validator) {
            $data = $notification->toDatabase($validator);

            return str_contains($data['message'], 'réservation')
                && $data['url'] === route('reservations.validations');
        });
    }

    public function test_creer_une_reservation_sur_une_activite_non_validee_ne_notifie_pas_les_valideurs(): void
    {
        Notification::fake();

        $requester = User::factory()->create();
        $validator = $this->userWithPermissions(RolePermission::RESERVATIONS_APPROVE);
        $activity = $this->createActivity($requester, ActivityStatus::PENDING);

        app(ReservationService::class)->create([
            'activity_id' => $activity->id,
            'salle_id' => $this->createSalle()->id,
            'start_at' => Carbon::parse('2027-01-02 10:00:00'),
            'end_at' => Carbon::parse('2027-01-02 12:00:00'),
        ], $requester);

        Notification::assertNotSentTo($validator, WorkflowNotification::class);
    }

    public function test_approuver_ou_rejeter_une_reservation_notifie_le_demandeur(): void
    {
        Notification::fake();

        $requester = User::factory()->create();
        $decider = $this->userWithPermissions(
            RolePermission::RESERVATIONS_APPROVE,
            RolePermission::RESERVATIONS_REJECT,
        );
        $activity = $this->createActivity($requester, ActivityStatus::VALIDATED);
        $service = app(ReservationService::class);

        $approved = $this->createReservation($requester, $activity, ReservationStatus::PENDING);
        $service->approve($approved, $decider, 'Approuvée');

        Notification::assertSentTo($requester, WorkflowNotification::class, function (WorkflowNotification $notification) use ($requester) {
            return str_contains($notification->toDatabase($requester)['message'], 'approuvée');
        });

        $rejected = $this->createReservation($requester, $activity, ReservationStatus::PENDING);
        $service->reject($rejected, $decider, 'Rejetée');

        Notification::assertSentTo($requester, WorkflowNotification::class, function (WorkflowNotification $notification) use ($requester) {
            return str_contains($notification->toDatabase($requester)['message'], 'rejetée');
        });
    }

    public function test_annuler_une_reservation_par_le_demandeur_notifie_les_valideurs(): void
    {
        Notification::fake();

        $requester = User::factory()->create();
        $validator = $this->userWithPermissions(RolePermission::RESERVATIONS_APPROVE);
        $activity = $this->createActivity($requester, ActivityStatus::VALIDATED);
        $reservation = $this->createReservation($requester, $activity, ReservationStatus::APPROVED);

        app(ReservationService::class)->cancel($reservation, $requester);

        Notification::assertSentTo($validator, WorkflowNotification::class, function (WorkflowNotification $notification) use ($validator, $reservation) {
            $data = $notification->toDatabase($validator);

            return str_contains($data['message'], 'annulée')
                && str_contains($data['message'], $reservation->salle->name)
                && $data['url'] === route('activities.show', $reservation->activity);
        });

        Notification::assertNotSentTo($requester, WorkflowNotification::class);
    }

    public function test_annuler_une_reservation_par_un_valideur_notifie_le_demandeur(): void
    {
        Notification::fake();

        $requester = User::factory()->create();
        $decider = $this->userWithPermissions(RolePermission::RESERVATIONS_APPROVE);
        $activity = $this->createActivity($requester, ActivityStatus::VALIDATED);
        $reservation = $this->createReservation($requester, $activity, ReservationStatus::APPROVED);

        app(ReservationService::class)->cancel($reservation, $decider);

        Notification::assertSentTo($requester, WorkflowNotification::class, function (WorkflowNotification $notification) use ($requester, $reservation) {
            $data = $notification->toDatabase($requester);

            return str_contains($data['message'], 'annulée')
                && $data['url'] === route('activities.show', $reservation->activity);
        });

        Notification::assertNotSentTo($decider, WorkflowNotification::class);
    }

    private function createActivity(User $owner, ActivityStatus $status): Activity
    {
        return Activity::create([
            'title' => 'Tournoi '.uniqid(),
            'start_at' => '2027-01-02 10:00:00',
            'status' => $status,
            'user_id' => $owner->id,
        ]);
    }

    private function createSalle(): Salle
    {
        return Salle::create([
            'name' => 'Amphithéâtre '.uniqid(),
            'type' => SalleType::AMPHI,
            'is_available' => true,
        ]);
    }

    private function createReservation(User $requester, Activity $activity, ReservationStatus $status): Reservation
    {
        return Reservation::create([
            'salle_id' => $this->createSalle()->id,
            'activity_id' => $activity->id,
            'requested_by' => $requester->id,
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
