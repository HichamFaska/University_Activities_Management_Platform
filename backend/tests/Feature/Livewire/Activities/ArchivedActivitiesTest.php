<?php

namespace Tests\Feature\Livewire\Activities;

use App\Enums\ActivityStatus;
use App\Enums\RolePermission;
use App\Livewire\Activities\ArchivedActivities;
use App\Livewire\Activities\IndexActivity;
use App\Models\Activity;
use App\Models\Permission;
use App\Models\Role;
use App\Models\User;
use App\Services\Authorization\Role\RolePermissionCacheService;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class ArchivedActivitiesTest extends TestCase
{
    use LazilyRefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
    }

    public function test_guests_are_redirected_to_login(): void
    {
        $this->get(route('activities.archived'))->assertRedirect(route('login'));
    }

    public function test_the_page_requires_the_activities_archive_permission(): void
    {
        $user = $this->userWithPermissions(RolePermission::ACTIVITIES_VIEW);

        $this->actingAs($user)
            ->get(route('activities.archived'))
            ->assertForbidden();

        Livewire::actingAs($user)
            ->test(ArchivedActivities::class)
            ->assertForbidden();
    }

    public function test_users_with_the_archive_permission_can_see_archived_activities(): void
    {
        $user = $this->userWithPermissions(RolePermission::ACTIVITIES_ARCHIVE);

        $this->actingAs($user)
            ->get(route('activities.archived'))
            ->assertOk()
            ->assertSee('Activités archivées');
    }

    public function test_the_page_lists_only_archived_activities(): void
    {
        $user = $this->userWithPermissions(RolePermission::ACTIVITIES_ARCHIVE);

        foreach (ActivityStatus::cases() as $status) {
            Activity::create([
                'title' => "Activité {$status->value}",
                'start_at' => '2026-12-20 10:00:00',
                'status' => $status->value,
                'user_id' => $user->id,
            ]);
        }

        Livewire::actingAs($user)
            ->test(ArchivedActivities::class)
            ->assertSee('Activité archived')
            ->assertDontSee('Activité draft')
            ->assertDontSee('Activité pending')
            ->assertDontSee('Activité validated')
            ->assertDontSee('Activité rejected');
    }

    public function test_archived_activities_can_be_searched_and_reset(): void
    {
        $user = $this->userWithPermissions(RolePermission::ACTIVITIES_ARCHIVE);

        Activity::create([
            'title' => 'Tournoi de football',
            'start_at' => '2026-12-20 10:00:00',
            'status' => ActivityStatus::ARCHIVED->value,
            'user_id' => $user->id,
        ]);

        Activity::create([
            'title' => 'Soirée culturelle',
            'start_at' => '2026-12-21 18:00:00',
            'status' => ActivityStatus::ARCHIVED->value,
            'user_id' => $user->id,
        ]);

        Livewire::actingAs($user)
            ->test(ArchivedActivities::class)
            ->set('search', 'football')
            ->assertSee('Tournoi de football')
            ->assertDontSee('Soirée culturelle')
            ->call('resetFilters')
            ->assertSee('Tournoi de football')
            ->assertSee('Soirée culturelle');
    }

    public function test_the_archived_activities_link_is_only_shown_on_the_index_to_archivists(): void
    {
        $archivist = $this->userWithPermissions(
            RolePermission::ACTIVITIES_VIEW,
            RolePermission::ACTIVITIES_ARCHIVE,
        );
        $viewer = $this->userWithPermissions(RolePermission::ACTIVITIES_VIEW);

        Livewire::actingAs($archivist)
            ->test(IndexActivity::class)
            ->assertSee('Activités archivées')
            ->assertSeeHtml('href="'.route('activities.archived').'"');

        Livewire::actingAs($viewer)
            ->test(IndexActivity::class)
            ->assertDontSee('Activités archivées')
            ->assertDontSeeHtml('href="'.route('activities.archived').'"');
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
