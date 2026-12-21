<?php

namespace Tests\Feature\Policies;

use App\Enums\ActivityStatus;
use App\Enums\RolePermission;
use App\Models\Activity;
use App\Models\Permission;
use App\Models\Role;
use App\Models\User;
use App\Policies\ActivityPolicy;
use App\Services\Authorization\Role\RolePermissionCacheService;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class ActivityPolicyTest extends TestCase {

    use LazilyRefreshDatabase;

    private ActivityPolicy $policy;

    protected function setUp(): void {
        parent::setUp();

        $this->policy = new ActivityPolicy();
    }

    public function test_le_proprietaire_peut_soumettre_uniquement_un_brouillon(): void
    {
        $owner = User::factory()->create();

        foreach (ActivityStatus::cases() as $status) {
            $activity = $this->makeActivity($owner, $status);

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
        $owner = User::factory()->create();

        foreach (ActivityStatus::cases() as $status) {
            $activity = $this->makeActivity($owner, $status);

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

    public function test_le_proprietaire_peut_archiver_uniquement_une_activite_validee(): void
    {
        $owner = User::factory()->create();

        foreach (ActivityStatus::cases() as $status) {
            $activity = $this->makeActivity($owner, $status);

            $this->assertSame(
                $status === ActivityStatus::VALIDATED,
                $this->policy->archive($owner, $activity),
                "Statut testé : {$status->value}"
            );
        }
    }

    public function test_seul_le_proprietaire_ou_un_utilisateur_autorise_peut_modifier(): void
    {
        $owner = User::factory()->create();
        $other = User::factory()->create();
        $activity = $this->makeActivity($owner, ActivityStatus::DRAFT);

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
        $activity = $this->makeActivity($owner, ActivityStatus::DRAFT);

        $this->assertFalse($this->policy->viewAny($other));
        $this->assertFalse($this->policy->create($other));
        $this->assertFalse($this->policy->view($other, $activity));
        $this->assertFalse($this->policy->update($other, $activity));
        $this->assertFalse($this->policy->delete($other, $activity));

        $this->assertTrue($this->policy->viewAny($authorized));
        $this->assertTrue($this->policy->create($authorized));
        $this->assertTrue($this->policy->view($authorized, $activity));
        $this->assertTrue($this->policy->update($authorized, $activity));
        $this->assertTrue($this->policy->delete($authorized, $activity));
    }

    public function test_le_proprietaire_peut_consulter_et_supprimer_son_activite_sans_permission(): void
    {
        $owner = User::factory()->create();
        $other = User::factory()->create();
        $activity = $this->makeActivity($owner, ActivityStatus::DRAFT);

        $this->assertTrue($this->policy->view($owner, $activity));
        $this->assertTrue($this->policy->delete($owner, $activity));
        $this->assertFalse($this->policy->view($other, $activity));
        $this->assertFalse($this->policy->delete($other, $activity));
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
            'title' => "Tournoi {$status->value}",
            'start_at' => '2026-12-20 10:00:00',
            'status' => $status->value,
            'user_id' => $owner->id,
        ]);
    }
}
