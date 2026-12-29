<?php

namespace Tests\Feature\Livewire\Activities;

use App\Enums\ActivityStatus;
use App\Enums\RolePermission;
use App\Livewire\Activities\IndexActivity;
use App\Livewire\Activities\MyActivities;
use App\Models\Activity;
use App\Models\Permission;
use App\Models\Role;
use App\Models\User;
use App\Services\Authorization\Role\RolePermissionCacheService;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class MyActivitiesTest extends TestCase
{
    use LazilyRefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
    }

    public function test_guests_are_redirected_to_login(): void
    {
        $this->get(route('activities.mine'))->assertRedirect(route('login'));
    }

    public function test_the_page_requires_the_activities_create_permission(): void
    {
        $user = $this->userWithPermissions(RolePermission::ACTIVITIES_VIEW);

        $this->actingAs($user)
            ->get(route('activities.mine'))
            ->assertForbidden();

        Livewire::actingAs($user)
            ->test(MyActivities::class)
            ->assertForbidden();
    }

    public function test_authenticated_creators_can_see_their_activities_page(): void
    {
        $user = $this->userWithPermissions(RolePermission::ACTIVITIES_CREATE);

        $this->actingAs($user)
            ->get(route('activities.mine'))
            ->assertOk()
            ->assertSee('Mes activités');
    }

    public function test_the_page_lists_only_the_authenticated_users_activities_with_every_status(): void
    {
        $owner = $this->userWithPermissions(RolePermission::ACTIVITIES_CREATE);
        $other = $this->userWithPermissions(RolePermission::ACTIVITIES_CREATE);

        foreach (ActivityStatus::cases() as $status) {
            Activity::create([
                'title' => "Mon activité {$status->value}",
                'start_at' => '2026-12-20 10:00:00',
                'status' => $status->value,
                'user_id' => $owner->id,
            ]);
        }

        Activity::create([
            'title' => 'Activité d\'un autre',
            'start_at' => '2026-12-20 10:00:00',
            'status' => ActivityStatus::VALIDATED->value,
            'user_id' => $other->id,
        ]);

        Livewire::actingAs($owner)
            ->test(MyActivities::class)
            ->assertSee('Mon activité draft')
            ->assertSee('Mon activité pending')
            ->assertSee('Mon activité validated')
            ->assertSee('Mon activité rejected')
            ->assertSee('Mon activité archived')
            ->assertSee('Brouillon')
            ->assertSee('Validée')
            ->assertDontSee('Activité d\'un autre');
    }

    public function test_my_activities_can_be_searched_and_reset(): void
    {
        $owner = $this->userWithPermissions(RolePermission::ACTIVITIES_CREATE);

        Activity::create([
            'title' => 'Tournoi de football',
            'start_at' => '2026-12-20 10:00:00',
            'status' => ActivityStatus::DRAFT->value,
            'user_id' => $owner->id,
        ]);

        Activity::create([
            'title' => 'Soirée culturelle',
            'start_at' => '2026-12-21 18:00:00',
            'status' => ActivityStatus::VALIDATED->value,
            'user_id' => $owner->id,
        ]);

        Livewire::actingAs($owner)
            ->test(MyActivities::class)
            ->set('search', 'football')
            ->assertSee('Tournoi de football')
            ->assertDontSee('Soirée culturelle')
            ->call('resetFilters')
            ->assertSee('Tournoi de football')
            ->assertSee('Soirée culturelle');
    }

    public function test_my_activities_can_be_filtered_by_status(): void
    {
        $owner = $this->userWithPermissions(RolePermission::ACTIVITIES_CREATE);

        Activity::create([
            'title' => 'Tournoi de football',
            'start_at' => '2026-12-20 10:00:00',
            'status' => ActivityStatus::DRAFT->value,
            'user_id' => $owner->id,
        ]);

        Activity::create([
            'title' => 'Soirée culturelle',
            'start_at' => '2026-12-21 18:00:00',
            'status' => ActivityStatus::VALIDATED->value,
            'user_id' => $owner->id,
        ]);

        Livewire::actingAs($owner)
            ->test(MyActivities::class)
            ->set('status', ActivityStatus::VALIDATED->value)
            ->assertSee('Soirée culturelle')
            ->assertDontSee('Tournoi de football')
            ->call('resetFilters')
            ->assertSee('Tournoi de football')
            ->assertSee('Soirée culturelle');
    }

    public function test_the_my_activities_link_is_only_shown_on_the_index_to_creators(): void
    {
        $creator = $this->userWithPermissions(
            RolePermission::ACTIVITIES_VIEW,
            RolePermission::ACTIVITIES_CREATE,
        );
        $viewer = $this->userWithPermissions(RolePermission::ACTIVITIES_VIEW);

        Livewire::actingAs($creator)
            ->test(IndexActivity::class)
            ->assertSee('Mes activités')
            ->assertSeeHtml('href="'.route('activities.mine').'"');

        Livewire::actingAs($viewer)
            ->test(IndexActivity::class)
            ->assertDontSee('Mes activités')
            ->assertDontSeeHtml('href="'.route('activities.mine').'"');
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
}
