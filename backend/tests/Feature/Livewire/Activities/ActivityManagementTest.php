<?php

namespace Tests\Feature\Livewire\Activities;

use App\Enums\ActivityStatus;
use App\Enums\RolePermission;
use App\Livewire\Activities\CreateActivity;
use App\Livewire\Activities\DeleteActivity;
use App\Livewire\Activities\EditActivity;
use App\Livewire\Activities\IndexActivity;
use App\Livewire\Activities\ShowActivity;
use App\Models\Activity;
use App\Models\Club;
use App\Models\Permission;
use App\Models\Role;
use App\Models\User;
use App\Services\Authorization\Role\RolePermissionCacheService;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class ActivityManagementTest extends TestCase
{
    use LazilyRefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
    }

    public function test_guests_are_redirected_to_login(): void
    {
        $this->get(route('activities.index'))->assertRedirect(route('login'));
    }

    public function test_authenticated_users_can_see_the_activities_feed(): void
    {
        $user = $this->userWithPermissions(RolePermission::ACTIVITIES_VIEW);

        $this->actingAs($user)
            ->get(route('activities.index'))
            ->assertOk()
            ->assertSee('Activités');
    }

    public function test_index_activity_requires_the_activities_view_permission(): void
    {
        $user = User::factory()->create();

        Livewire::actingAs($user)
            ->test(IndexActivity::class)
            ->assertForbidden();
    }

    public function test_activities_are_displayed_as_posts_with_their_information(): void
    {
        $user = $this->userWithPermissions(RolePermission::ACTIVITIES_VIEW);
        $user->update(['first_name' => 'Jane', 'last_name' => 'Doe']);
        $club = $this->makeClub(['name' => 'Football Club']);

        $activity = Activity::create([
            'title' => 'Tournoi inter-clubs',
            'description' => 'Un tournoi convivial.',
            'start_at' => '2026-12-20 10:00:00',
            'status' => ActivityStatus::VALIDATED->value,
            'user_id' => $user->id,
            'capacity' => 50,
        ]);

        $activity->clubs()->attach($club);

        Livewire::actingAs($user)
            ->test(IndexActivity::class)
            ->assertSee('Tournoi inter-clubs')
            ->assertSee('Un tournoi convivial.')
            ->assertDontSee('Jane Doe')
            ->assertSee('Football Club')
            ->assertSee('Il y a')
            ->assertSeeHtml('href="'.route('clubs.show', $club).'"');
    }

    public function test_the_index_only_lists_validated_activities(): void
    {
        $user = $this->userWithPermissions(RolePermission::ACTIVITIES_VIEW);

        foreach (ActivityStatus::cases() as $status) {
            Activity::create([
                'title' => "Activité {$status->value}",
                'start_at' => '2026-12-20 10:00:00',
                'status' => $status->value,
            ]);
        }

        Livewire::actingAs($user)
            ->test(IndexActivity::class)
            ->assertSee('Activité validated')
            ->assertDontSee('Activité draft')
            ->assertDontSee('Activité pending')
            ->assertDontSee('Activité rejected')
            ->assertDontSee('Activité archived');
    }

    public function test_validated_activities_can_be_searched(): void
    {
        $user = $this->userWithPermissions(RolePermission::ACTIVITIES_VIEW);

        Activity::create([
            'title' => 'Tournoi de football',
            'start_at' => '2026-12-20 10:00:00',
            'status' => ActivityStatus::VALIDATED->value,
        ]);

        Activity::create([
            'title' => 'Soirée culturelle',
            'start_at' => '2026-12-21 18:00:00',
            'status' => ActivityStatus::VALIDATED->value,
        ]);

        Activity::create([
            'title' => 'Tournoi en brouillon',
            'start_at' => '2026-12-22 10:00:00',
            'status' => ActivityStatus::DRAFT->value,
        ]);

        Livewire::actingAs($user)
            ->test(IndexActivity::class)
            ->set('search', 'football')
            ->assertSee('Tournoi de football')
            ->assertDontSee('Soirée culturelle')
            ->assertDontSee('Tournoi en brouillon')
            ->call('resetFilters')
            ->assertSee('Soirée culturelle')
            ->assertSee('Tournoi de football')
            ->assertDontSee('Tournoi en brouillon');
    }

    public function test_an_activity_can_be_created_with_clubs(): void
    {
        $user = $this->userWithPermissions(RolePermission::ACTIVITIES_CREATE);
        $club = $this->makeClub(['name' => 'Football Club']);

        Livewire::actingAs($user)
            ->test(CreateActivity::class)
            ->set('form.title', 'Tournoi inter-clubs')
            ->set('form.description', 'Un tournoi convivial.')
            ->set('form.start_at', '2026-12-20T10:00')
            ->set('form.end_at', '2026-12-20T18:00')
            ->set('form.capacity', '50')
            ->set('form.club_ids', [$club->id])
            ->call('save')
            ->assertHasNoErrors()
            ->assertRedirect(route('activities.show', ['activity' => 'tournoi-inter-clubs']));

        $activity = Activity::query()->where('title', 'Tournoi inter-clubs')->firstOrFail();

        $this->assertSame('tournoi-inter-clubs', $activity->slug);
        $this->assertSame(ActivityStatus::DRAFT, $activity->status);
        $this->assertSame($user->id, $activity->user_id);
        $this->assertSame(50, $activity->capacity);
        $this->assertTrue($activity->clubs->contains($club));
    }

    public function test_an_activity_can_be_created_with_multiple_organizing_clubs(): void
    {
        $user = $this->userWithPermissions(RolePermission::ACTIVITIES_CREATE);
        $firstClub = $this->makeClub(['name' => 'Football Club']);
        $secondClub = $this->makeClub(['name' => 'Basketball Club']);

        Livewire::actingAs($user)
            ->test(CreateActivity::class)
            ->set('form.title', 'Tournoi multi-clubs')
            ->set('form.start_at', '2026-12-20T10:00')
            ->set('form.club_ids', [$firstClub->id, $secondClub->id])
            ->call('save')
            ->assertHasNoErrors();

        $activity = Activity::query()->where('title', 'Tournoi multi-clubs')->firstOrFail();

        $this->assertCount(2, $activity->clubs);
        $this->assertTrue($activity->clubs->contains($firstClub));
        $this->assertTrue($activity->clubs->contains($secondClub));
    }

    public function test_an_activity_cannot_be_created_without_organizing_club(): void
    {
        $user = $this->userWithPermissions(RolePermission::ACTIVITIES_CREATE);

        Livewire::actingAs($user)
            ->test(CreateActivity::class)
            ->set('form.title', 'Tournoi sans club')
            ->set('form.start_at', '2026-12-20T10:00')
            ->set('form.club_ids', [])
            ->call('save')
            ->assertHasErrors('form.club_ids');

        $this->assertDatabaseMissing('activities', ['title' => 'Tournoi sans club']);
    }

    public function test_an_activity_cannot_be_updated_without_organizing_club(): void
    {
        $user = $this->userWithPermissions(RolePermission::ACTIVITIES_UPDATE);
        $club = $this->makeClub(['name' => 'Football Club']);

        $activity = Activity::create([
            'title' => 'Tournoi',
            'start_at' => '2026-12-20 10:00:00',
            'status' => ActivityStatus::DRAFT->value,
            'user_id' => $user->id,
        ]);
        $activity->clubs()->attach($club);

        Livewire::actingAs($user)
            ->test(EditActivity::class, ['activity' => $activity])
            ->set('form.club_ids', [])
            ->call('save')
            ->assertHasErrors('form.club_ids');

        $this->assertTrue($activity->fresh()->clubs->contains($club));
    }

    public function test_an_activity_can_be_updated(): void
    {
        $user = $this->userWithPermissions(RolePermission::ACTIVITIES_UPDATE);
        $club = $this->makeClub(['name' => 'Football Club']);

        $activity = Activity::create([
            'title' => 'Tournoi',
            'start_at' => '2026-12-20 10:00:00',
            'status' => ActivityStatus::DRAFT->value,
            'user_id' => $user->id,
        ]);
        $activity->clubs()->attach($club);

        Livewire::actingAs($user)
            ->test(EditActivity::class, ['activity' => $activity])
            ->set('form.title', 'Grand tournoi')
            ->set('form.club_ids', [$club->id])
            ->call('save')
            ->assertHasNoErrors()
            ->assertRedirect(route('activities.show', ['activity' => 'grand-tournoi']));

        $activity->refresh();

        $this->assertSame('Grand tournoi', $activity->title);
        $this->assertSame('grand-tournoi', $activity->slug);
        $this->assertSame(ActivityStatus::DRAFT, $activity->status);
        $this->assertTrue($activity->clubs->contains($club));
    }

    public function test_modifier_une_activite_la_repasse_en_brouillon(): void
    {
        $user = $this->userWithPermissions(
            RolePermission::ACTIVITIES_UPDATE,
            RolePermission::ACTIVITIES_SUBMIT,
        );
        $club = $this->makeClub(['name' => 'Football Club']);

        $activity = Activity::create([
            'title' => 'Tournoi',
            'start_at' => '2026-12-20 10:00:00',
            'status' => ActivityStatus::VALIDATED->value,
            'user_id' => $user->id,
        ]);
        $activity->clubs()->attach($club);

        Livewire::actingAs($user)
            ->test(EditActivity::class, ['activity' => $activity])
            ->set('form.title', 'Grand tournoi')
            ->set('form.club_ids', [$club->id])
            ->call('save')
            ->assertHasNoErrors();

        $this->assertSame(ActivityStatus::DRAFT, $activity->fresh()->status);

        Livewire::actingAs($user)
            ->test(ShowActivity::class, ['activity' => $activity->fresh()])
            ->assertSee('Soumettre');
    }

    public function test_an_activity_can_be_deleted_from_the_feed(): void
    {
        $user = $this->userWithPermissions(RolePermission::ACTIVITIES_DELETE);
        $club = $this->makeClub(['name' => 'Football Club']);

        $activity = Activity::create([
            'title' => 'Tournoi',
            'start_at' => '2026-12-20 10:00:00',
            'user_id' => $user->id,
        ]);
        $activity->clubs()->attach($club);

        Livewire::actingAs($user)
            ->test(DeleteActivity::class, ['activity' => $activity])
            ->call('delete')
            ->assertDispatched('activity-updated');

        $this->assertSoftDeleted('activities', ['id' => $activity->id]);
    }

    public function test_only_a_validated_activity_can_be_archived_from_the_show_page(): void
    {
        $user = User::factory()->create();

        $activity = Activity::create([
            'title' => 'Tournoi',
            'start_at' => '2026-12-20 10:00:00',
            'status' => ActivityStatus::PENDING->value,
            'user_id' => $user->id,
        ]);

        Livewire::actingAs($user)
            ->test(ShowActivity::class, ['activity' => $activity])
            ->call('archive')
            ->assertSet('activity.status', ActivityStatus::PENDING);

        $this->assertSame(ActivityStatus::PENDING, $activity->fresh()->status);
    }

    public function test_activity_status_actions_are_available_on_the_show_page(): void
    {
        $user = $this->userWithPermissions(RolePermission::ACTIVITIES_SUBMIT);
        $club = $this->makeClub(['name' => 'Football Club']);

        $activity = Activity::create([
            'title' => 'Tournoi',
            'start_at' => '2026-12-20 10:00:00',
            'status' => ActivityStatus::DRAFT->value,
            'user_id' => $user->id,
        ]);
        $activity->clubs()->attach($club);

        Livewire::actingAs($user)
            ->test(ShowActivity::class, ['activity' => $activity])
            ->assertSee('Tournoi')
            ->assertSeeHtml('href="'.route('users.show', $user).'"')
            ->call('submit')
            ->assertSet('activity.status', ActivityStatus::PENDING);
    }

    public function test_viewing_an_activity_respects_the_view_policy(): void
    {
        $owner = User::factory()->create();
        $other = User::factory()->create();
        $viewer = $this->userWithPermissions(RolePermission::ACTIVITIES_VIEW);

        $draft = Activity::create([
            'title' => 'Tournoi brouillon',
            'start_at' => '2026-12-20 10:00:00',
            'status' => ActivityStatus::DRAFT->value,
            'user_id' => $owner->id,
        ]);

        $validated = Activity::create([
            'title' => 'Tournoi validé',
            'start_at' => '2026-12-20 10:00:00',
            'status' => ActivityStatus::VALIDATED->value,
            'user_id' => $owner->id,
        ]);

        $this->actingAs($owner)
            ->get(route('activities.show', $draft))
            ->assertOk();

        $this->actingAs($other)
            ->get(route('activities.show', $validated))
            ->assertForbidden();

        $this->actingAs($viewer)
            ->get(route('activities.show', $draft))
            ->assertForbidden();

        $this->actingAs($viewer)
            ->get(route('activities.show', $validated))
            ->assertOk();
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

    public function test_a_rejected_activity_can_be_resubmitted_from_the_show_page(): void
    {
        $user = $this->userWithPermissions(RolePermission::ACTIVITIES_SUBMIT);
        $club = $this->makeClub(['name' => 'Football Club']);

        $activity = Activity::create([
            'title' => 'Tournoi',
            'start_at' => '2026-12-20 10:00:00',
            'status' => ActivityStatus::REJECTED->value,
            'user_id' => $user->id,
        ]);
        $activity->clubs()->attach($club);

        Livewire::actingAs($user)
            ->test(ShowActivity::class, ['activity' => $activity])
            ->assertDontSee('Soumettre')
            ->assertSee('Resoumettre')
            ->call('resubmit')
            ->assertSet('activity.status', ActivityStatus::PENDING);
    }
}
