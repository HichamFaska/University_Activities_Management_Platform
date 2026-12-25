<?php

namespace Tests\Feature\Livewire\Clubs;

use App\Enums\MemberStatus;
use App\Enums\RolePermission;
use App\Enums\UserRole;
use App\Livewire\Clubs\ClubMandateHistory;
use App\Models\Club;
use App\Models\Mandate;
use App\Models\Permission;
use App\Models\Position;
use App\Models\Role;
use App\Models\User;
use App\Services\Authorization\Role\RolePermissionCacheService;
use Database\Seeders\PermissionSeeder;
use Database\Seeders\PositionPermissionSeeder;
use Database\Seeders\PositionSeeder;
use Database\Seeders\RolePermissionSeeder;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class MandateHistoryTest extends TestCase
{
    use LazilyRefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
    }

    public function test_history_page_lists_expired_mandates_without_actions(): void
    {
        $club = $this->makeClub(['name' => 'Football Club']);
        $otherClub = $this->makeClub(['name' => 'Basketball Club']);
        $viewer = $this->userWithPermissions(
            RolePermission::CLUBS_VIEW,
            RolePermission::MANDATES_VIEW_HISTORY,
        );
        $activeMember = $this->activeMember($club);
        $expiredMember = $this->activeMember($club);
        $otherClubMember = $this->activeMember($otherClub);
        $president = Position::firstOrCreate(['name' => 'Président']);
        $secretary = Position::firstOrCreate(['name' => 'Secrétaire']);

        $this->createMandate(
            $club,
            $activeMember,
            $president,
            today()->subMonth(),
            today()->addYear(),
        );
        $expiredMandate = $this->createMandate(
            $club,
            $expiredMember,
            $secretary,
            today()->subYear(),
            today()->subDay(),
        );
        $this->createMandate(
            $otherClub,
            $otherClubMember,
            $president,
            today()->subYear(),
            today()->subDay(),
        );

        $this->actingAs($viewer)
            ->get(route('clubs.show', $club))
            ->assertOk()
            ->assertSee(route('clubs.mandates.history', $club));

        $this->actingAs($viewer)
            ->get(route('clubs.mandates.history', $club))
            ->assertOk()
            ->assertSee('Historique des mandats')
            ->assertSee($expiredMember->full_name)
            ->assertSee($secretary->name)
            ->assertDontSee($activeMember->full_name)
            ->assertDontSee($president->name)
            ->assertDontSee($otherClubMember->full_name)
            ->assertDontSee('Actions');

        Livewire::actingAs($viewer)
            ->test(ClubMandateHistory::class, ['club' => $club])
            ->assertViewHas('mandates', function ($mandates) use ($expiredMandate) {
                return $mandates->pluck('id')->all() === [$expiredMandate->id];
            });
    }

    public function test_history_page_requires_the_view_history_permission(): void
    {
        $parrain = $this->userWithPermissions(RolePermission::CLUBS_VIEW);
        $club = $this->makeClub([
            'name' => 'Football Club',
            'parrain_id' => $parrain->id,
        ]);
        $officeViewer = $this->userWithPermissions(
            RolePermission::CLUBS_VIEW,
            RolePermission::MANDATES_VIEW,
            RolePermission::MANDATES_CREATE,
            RolePermission::MANDATES_UPDATE,
            RolePermission::MANDATES_DELETE,
        );

        $this->actingAs($officeViewer)
            ->get(route('clubs.show', $club))
            ->assertOk()
            ->assertDontSee(route('clubs.mandates.history', $club));

        $this->actingAs($officeViewer)
            ->get(route('clubs.office', $club))
            ->assertOk();

        $this->actingAs($officeViewer)
            ->get(route('clubs.mandates.history', $club))
            ->assertForbidden();

        $this->actingAs($parrain)
            ->get(route('clubs.office', $club))
            ->assertOk();

        $this->actingAs($parrain)
            ->get(route('clubs.mandates.history', $club))
            ->assertForbidden();
    }

    public function test_history_permission_is_only_granted_to_admin_manager_role_and_president_position(): void
    {
        $this->seed([
            RoleSeeder::class,
            PermissionSeeder::class,
            RolePermissionSeeder::class,
            PositionSeeder::class,
            PositionPermissionSeeder::class,
        ]);

        $permission = Permission::query()
            ->where('name', RolePermission::MANDATES_VIEW_HISTORY->value)
            ->sole();

        $roles = Role::query()
            ->whereHas('permissions', fn ($query) => $query->where('permissions.id', $permission->id))
            ->pluck('name')
            ->all();

        $positions = Position::query()
            ->whereHas('permissions', fn ($query) => $query->where('permissions.id', $permission->id))
            ->pluck('name')
            ->all();

        $expectedRoles = [
            UserRole::ADMIN->value,
            UserRole::EXTRACURRICULAR_MANAGER->value,
        ];
        sort($roles);
        sort($expectedRoles);

        $this->assertSame($expectedRoles, $roles);
        $this->assertSame(['Président'], $positions);
    }

    private function activeMember(Club $club): User
    {
        $user = User::factory()->create();

        $club->users()->attach($user->id, [
            'join_at' => today()->toDateString(),
            'status' => MemberStatus::ACTIVE->value,
        ]);

        return $user;
    }

    private function createMandate(
        Club $club,
        User $user,
        Position $position,
        mixed $startAt,
        mixed $endAt,
    ): Mandate {
        return Mandate::create([
            'user_id' => $user->id,
            'club_id' => $club->id,
            'position_id' => $position->id,
            'start_at' => $startAt->toDateString(),
            'end_at' => $endAt->toDateString(),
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
