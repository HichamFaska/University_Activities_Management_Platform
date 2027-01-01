<?php

namespace Tests\Feature\Livewire;

use App\Enums\ActivityStatus;
use App\Enums\RolePermission;
use App\Livewire\Calendar\IndexCalendar;
use App\Models\Activity;
use App\Models\Permission;
use App\Models\Role;
use App\Models\User;
use App\Services\Authorization\Role\RolePermissionCacheService;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class CalendarTest extends TestCase {

    use LazilyRefreshDatabase;

    protected function setUp(): void {
        parent::setUp();

        $this->withoutVite();
    }

    public function test_le_calendrier_affiche_les_activites_validees(): void
    {
        $role = Role::create(['name' => 'Role '.uniqid()]);
        $permission = Permission::firstOrCreate(['name' => RolePermission::ACTIVITIES_VIEW->value]);
        $role->permissions()->attach($permission);
        app(RolePermissionCacheService::class)->forget($role);

        $user = User::factory()->create(['role_id' => $role->id]);

        $activity = Activity::create([
            'title' => 'Tournoi du calendrier',
            'start_at' => now()->format('Y-m-d').' 10:00:00',
            'end_at' => now()->format('Y-m-d').' 12:00:00',
            'status' => ActivityStatus::VALIDATED,
            'user_id' => $user->id,
        ]);

        Livewire::actingAs($user)
            ->test(IndexCalendar::class)
            ->assertOk()
            ->assertSee($activity->title);
    }
}
