<?php

namespace Tests\Feature\Livewire\Activities;

use App\Enums\ActivityStatus;
use App\Enums\RolePermission;
use App\Enums\ValidationStatus;
use App\Livewire\Activities\ShowActivity;
use App\Models\Activity;
use App\Models\ActivityReport;
use App\Models\Permission;
use App\Models\Role;
use App\Models\User;
use App\Notifications\WorkflowNotification;
use App\Services\ActivityReportService;
use App\Services\Authorization\Role\RolePermissionCacheService;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Livewire\Livewire;
use Tests\TestCase;

class ActivityReportTest extends TestCase {

    use LazilyRefreshDatabase;

    protected function setUp(): void {
        parent::setUp();

        $this->withoutVite();
    }

    public function test_le_createur_de_l_activite_peut_rediger_un_bilan(): void {
        $owner = User::factory()->create();
        $activity = $this->createActivity($owner);

        Livewire::actingAs($owner)
            ->test(ShowActivity::class, ['activity' => $activity])
            ->set('activeTab', 'report')
            ->set('reportContent', 'Bilan de l\'activité : 30 participants.')
            ->call('saveReport')
            ->assertHasNoErrors()
            ->assertSee('Bilan de l\'activité : 30 participants.');

        $this->assertDatabaseHas('activity_reports', [
            'activity_id' => $activity->id,
            'user_id' => $owner->id,
            'content' => 'Bilan de l\'activité : 30 participants.',
            'decision' => ValidationStatus::PENDING->value,
        ]);
    }

    public function test_un_autre_utilisateur_ne_peut_pas_rediger_le_bilan(): void {
        $owner = User::factory()->create();
        $other = $this->userWithPermissions(RolePermission::ACTIVITIES_VIEW);
        $activity = $this->createActivity($owner);

        Livewire::actingAs($other)
            ->test(ShowActivity::class, ['activity' => $activity])
            ->set('activeTab', 'report')
            ->set('reportContent', 'Bilan non autorisé')
            ->call('saveReport')
            ->assertForbidden();

        $this->assertDatabaseCount('activity_reports', 0);
    }

    public function test_le_valideur_peut_approuver_le_bilan(): void {
        $owner = User::factory()->create();
        $validator = $this->userWithPermissions(
            RolePermission::ACTIVITIES_VIEW,
            RolePermission::ACTIVITIES_VALIDATE,
            RolePermission::ACTIVITIES_REJECT,
        );
        $activity = $this->createActivity($owner);
        $report = ActivityReport::create([
            'activity_id' => $activity->id,
            'user_id' => $owner->id,
            'content' => 'Bilan à valider',
        ]);

        Livewire::actingAs($validator)
            ->test(ShowActivity::class, ['activity' => $activity])
            ->set('activeTab', 'report')
            ->set('reportDecisionForm.comments', 'Bilan conforme.')
            ->call('approveReport')
            ->assertHasNoErrors();

        $report->refresh();

        $this->assertSame(ValidationStatus::APPROVED, $report->decision);
        $this->assertSame($validator->id, $report->validator_id);
        $this->assertSame('Bilan conforme.', $report->comments);
    }

    public function test_le_valideur_peut_rejeter_le_bilan(): void {
        $owner = User::factory()->create();
        $validator = $this->userWithPermissions(
            RolePermission::ACTIVITIES_VIEW,
            RolePermission::ACTIVITIES_VALIDATE,
            RolePermission::ACTIVITIES_REJECT,
        );
        $activity = $this->createActivity($owner);
        $report = ActivityReport::create([
            'activity_id' => $activity->id,
            'user_id' => $owner->id,
            'content' => 'Bilan incomplet',
        ]);

        Livewire::actingAs($validator)
            ->test(ShowActivity::class, ['activity' => $activity])
            ->set('activeTab', 'report')
            ->set('reportDecisionForm.comments', 'Merci de compléter le bilan.')
            ->call('rejectReport')
            ->assertHasNoErrors();

        $report->refresh();

        $this->assertSame(ValidationStatus::REJECTED, $report->decision);
        $this->assertSame($validator->id, $report->validator_id);
    }

    public function test_un_bilan_approuve_ne_peut_plus_etre_modifie(): void {
        $owner = User::factory()->create();
        $activity = $this->createActivity($owner);
        ActivityReport::create([
            'activity_id' => $activity->id,
            'user_id' => $owner->id,
            'content' => 'Bilan validé',
            'decision' => ValidationStatus::APPROVED,
        ]);

        Livewire::actingAs($owner)
            ->test(ShowActivity::class, ['activity' => $activity])
            ->set('activeTab', 'report')
            ->set('reportContent', 'Modification interdite')
            ->call('saveReport')
            ->assertForbidden();
    }

    public function test_soumettre_un_bilan_notifie_les_valideurs(): void
    {
        Notification::fake();

        $owner = User::factory()->create();
        $validator = $this->userWithPermissions(RolePermission::ACTIVITIES_VALIDATE);
        $activity = $this->createActivity($owner);

        app(ActivityReportService::class)->save($activity, $owner, 'Bilan à valider');

        Notification::assertSentTo($validator, WorkflowNotification::class, function (WorkflowNotification $notification) use ($validator, $activity) {
            $data = $notification->toDatabase($validator);

            return str_contains($data['message'], $activity->title)
                && str_contains($data['message'], 'bilan')
                && $data['url'] === route('activities.show', $activity);
        });
    }

    public function test_approuver_ou_rejeter_un_bilan_notifie_le_createur(): void
    {
        Notification::fake();

        $owner = User::factory()->create();
        $validator = $this->userWithPermissions(
            RolePermission::ACTIVITIES_VALIDATE,
            RolePermission::ACTIVITIES_REJECT,
        );

        $activity = $this->createActivity($owner);
        $service = app(ActivityReportService::class);
        $report = $service->save($activity, $owner, 'Bilan à traiter');

        $service->approve($report, $validator, 'Bilan conforme');

        Notification::assertSentTo($owner, WorkflowNotification::class, function (WorkflowNotification $notification) use ($owner, $activity) {
            $data = $notification->toDatabase($owner);

            return str_contains($data['message'], $activity->title)
                && str_contains($data['message'], 'approuvé');
        });

        $otherActivity = $this->createActivity($owner);
        $otherReport = $service->save($otherActivity, $owner, 'Bilan à rejeter');
        $service->reject($otherReport, $validator, 'Bilan incomplet');

        Notification::assertSentTo($owner, WorkflowNotification::class, function (WorkflowNotification $notification) use ($owner, $otherActivity) {
            $data = $notification->toDatabase($owner);

            return str_contains($data['message'], $otherActivity->title)
                && str_contains($data['message'], 'rejeté');
        });
    }

    public function test_le_bilan_ne_peut_pas_etre_cree_ou_modifie_avant_la_fin_de_l_activite(): void
    {
        $owner = User::factory()->create();
        $activity = Activity::create([
            'title' => 'Activité future '.uniqid(),
            'start_at' => now()->addDay(),
            'end_at' => now()->addDays(2),
            'status' => ActivityStatus::VALIDATED->value,
            'user_id' => $owner->id,
        ]);

        Livewire::actingAs($owner)
            ->test(ShowActivity::class, ['activity' => $activity])
            ->set('activeTab', 'report')
            ->assertDontSee('Soumettre le bilan')
            ->set('reportContent', 'Bilan trop tôt')
            ->call('saveReport')
            ->assertForbidden();

        $report = ActivityReport::create([
            'activity_id' => $activity->id,
            'user_id' => $owner->id,
            'content' => 'Bilan existant',
        ]);

        Livewire::actingAs($owner)
            ->test(ShowActivity::class, ['activity' => $activity])
            ->set('activeTab', 'report')
            ->set('reportContent', 'Modification trop tôt')
            ->call('saveReport')
            ->assertForbidden();

        $this->assertSame('Bilan existant', $report->fresh()->content);
    }

    public function test_un_bilan_approuve_permet_l_archivage_par_un_utilisateur_autorise(): void
    {
        $owner = User::factory()->create();
        $archiver = $this->userWithPermissions(
            RolePermission::ACTIVITIES_ARCHIVE,
            RolePermission::ACTIVITIES_VIEW,
        );
        $activity = $this->createActivity($owner);
        ActivityReport::create([
            'activity_id' => $activity->id,
            'user_id' => $owner->id,
            'content' => 'Bilan approuvé',
            'decision' => ValidationStatus::APPROVED,
        ]);

        Livewire::actingAs($archiver)
            ->test(ShowActivity::class, ['activity' => $activity])
            ->call('archive')
            ->assertSet('activity.status', ActivityStatus::ARCHIVED);

        $this->assertSame(ActivityStatus::ARCHIVED, $activity->fresh()->status);
    }

    private function createActivity(User $owner): Activity {
        return Activity::create([
            'title' => 'Activité avec bilan '.uniqid(),
            'start_at' => '2026-12-20 10:00:00',
            'end_at' => '2026-12-20 12:00:00',
            'status' => ActivityStatus::VALIDATED->value,
            'user_id' => $owner->id,
        ]);
    }

    private function userWithPermissions(RolePermission ...$permissions): User {
        $role = Role::create(['name' => 'Role '.uniqid()]);

        foreach ($permissions as $permission) {
            $model = Permission::firstOrCreate(['name' => $permission->value]);
            $role->permissions()->attach($model);
        }

        app(RolePermissionCacheService::class)->forget($role);

        return User::factory()->create(['role_id' => $role->id]);
    }
}
