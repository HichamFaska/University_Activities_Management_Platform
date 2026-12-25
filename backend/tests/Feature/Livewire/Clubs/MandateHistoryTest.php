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
            ->assertSee('Toutes les années')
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

    public function test_history_can_be_searched_by_member_or_position(): void
    {
        $club = $this->makeClub(['name' => 'Football Club']);
        $viewer = $this->userWithPermissions(
            RolePermission::CLUBS_VIEW,
            RolePermission::MANDATES_VIEW_HISTORY,
        );
        $ali = $this->activeMember($club, [
            'first_name' => 'Ali',
            'last_name' => 'Benali',
            'email' => 'ali@example.com',
        ]);
        $sara = $this->activeMember($club, [
            'first_name' => 'Sara',
            'last_name' => 'Amrani',
            'email' => 'sara@example.com',
        ]);
        $president = Position::firstOrCreate(['name' => 'Président']);
        $secretary = Position::firstOrCreate(['name' => 'Secrétaire']);

        $aliMandate = $this->createMandate(
            $club,
            $ali,
            $president,
            today()->subYears(2)->startOfYear(),
            today()->subYears(2)->endOfYear(),
        );
        $saraMandate = $this->createMandate(
            $club,
            $sara,
            $secretary,
            today()->subYear()->startOfYear(),
            today()->subYear()->endOfYear(),
        );

        Livewire::actingAs($viewer)
            ->test(ClubMandateHistory::class, ['club' => $club])
            ->set('search', 'Sara')
            ->assertViewHas('mandates', fn ($mandates) => $mandates->pluck('id')->all() === [$saraMandate->id])
            ->set('search', 'Président')
            ->assertViewHas('mandates', fn ($mandates) => $mandates->pluck('id')->all() === [$aliMandate->id])
            ->set('search', 'introuvable')
            ->assertViewHas('mandates', fn ($mandates) => $mandates->isEmpty());
    }

    public function test_history_can_be_filtered_by_year(): void
    {
        $club = $this->makeClub(['name' => 'Football Club']);
        $viewer = $this->userWithPermissions(
            RolePermission::CLUBS_VIEW,
            RolePermission::MANDATES_VIEW_HISTORY,
        );
        $ali = $this->activeMember($club);
        $sara = $this->activeMember($club);
        $president = Position::firstOrCreate(['name' => 'Président']);
        $secretary = Position::firstOrCreate(['name' => 'Secrétaire']);
        $oldStart = today()->subYears(2)->startOfYear();
        $recentStart = today()->subYear()->startOfYear();

        $oldMandate = $this->createMandate(
            $club,
            $ali,
            $president,
            $oldStart,
            today()->subYears(2)->endOfYear(),
        );
        $recentMandate = $this->createMandate(
            $club,
            $sara,
            $secretary,
            $recentStart,
            today()->subYear()->endOfYear(),
        );

        Livewire::actingAs($viewer)
            ->test(ClubMandateHistory::class, ['club' => $club])
            ->assertViewHas('years', fn ($years) => $years === [$recentStart->year, $oldStart->year])
            ->set('year', (string) $oldStart->year)
            ->assertViewHas('mandates', fn ($mandates) => $mandates->pluck('id')->all() === [$oldMandate->id])
            ->set('year', '')
            ->assertViewHas('mandates', fn ($mandates) => $mandates->pluck('id')->all() === [$recentMandate->id, $oldMandate->id]);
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

    private function activeMember(Club $club, array $attributes = []): User
    {
        $user = User::factory()->create($attributes);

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
