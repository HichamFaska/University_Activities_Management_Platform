<?php

namespace Tests\Concerns;

use App\Enums\ActivityStatus;
use App\Enums\MemberStatus;
use App\Enums\RolePermission;
use App\Models\Activity;
use App\Models\Club;
use App\Models\Mandate;
use App\Models\Permission;
use App\Models\Position;
use App\Models\Role;
use App\Models\User;
use App\Services\Authorization\Position\PositionPermissionCacheService;
use App\Services\Authorization\Role\RolePermissionCacheService;
use Illuminate\Support\Carbon;

trait InteractsWithActivityRegistration {

    protected function createUserWithPermissions(array $permissions, array $attributes = []): User {
        $role = Role::create(['name' => 'Rôle '.uniqid()]);

        $this->syncRolePermissions($role, $permissions);

        return User::factory()->create([
            ...$attributes,
            'role_id' => $role->id,
        ]);
    }

    protected function syncRolePermissions(Role $role, array $permissions): void {
        $permissionIds = collect($permissions)
            ->map(fn (RolePermission|string $permission) => Permission::firstOrCreate([
                'name' => $permission instanceof RolePermission ? $permission->value : $permission,
            ])->id)
            ->all();

        $role->permissions()->sync($permissionIds);

        app(RolePermissionCacheService::class)->forget($role);
    }

    protected function createPositionWithPermissions(string $name, array $permissions): Position {
        $position = Position::create(['name' => $name]);

        $permissionIds = collect($permissions)
            ->map(fn (RolePermission|string $permission) => Permission::firstOrCreate([
                'name' => $permission instanceof RolePermission ? $permission->value : $permission,
            ])->id)
            ->all();

        $position->permissions()->sync($permissionIds);

        app(PositionPermissionCacheService::class)->forget($position);

        return $position;
    }

    protected function addMember(Club $club, User $user, MemberStatus $status = MemberStatus::ACTIVE): void {
        $club->users()->attach($user->id, [
            'status' => $status->value,
            'join_at' => now()->toDateString(),
        ]);
    }

    protected function giveMandate(
        Club $club,
        User $user,
        Position $position,
        ?Carbon $startAt = null,
        ?Carbon $endAt = null
    ): Mandate {
        return Mandate::create([
            'user_id' => $user->id,
            'club_id' => $club->id,
            'position_id' => $position->id,
            'start_at' => ($startAt ?? now()->subMonth())->toDateString(),
            'end_at' => ($endAt ?? now()->addMonth())->toDateString(),
        ]);
    }

    protected function createActivity(User $owner, array $attributes = [], array $clubs = []): Activity {
        $activity = Activity::create([
            'title' => 'Activité '.uniqid(),
            'start_at' => now()->addWeek(),
            'status' => ActivityStatus::VALIDATED->value,
            'user_id' => $owner->id,
            'registration_starts_at' => now()->subDay(),
            'registration_ends_at' => now()->addDay(),
            ...$attributes,
        ]);

        if ($clubs !== []) {
            $activity->clubs()->attach(collect($clubs)->pluck('id')->all());
        }

        return $activity;
    }

    protected function eligibleParticipant(Club $club, array $attributes = []): User {
        $user = $this->createUserWithPermissions(
            [RolePermission::ACTIVITIES_PARTICIPATE],
            $attributes
        );

        $this->addMember($club, $user);

        return $user;
    }

    protected function managerWithViewParticipantsPermission(array $attributes = []): User {
        return $this->createUserWithPermissions(
            [RolePermission::ACTIVITIES_VIEW_PARTICIPANTS],
            $attributes
        );
    }
}
