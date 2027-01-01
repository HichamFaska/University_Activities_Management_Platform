<?php

namespace Tests\Feature\Livewire\Notifications;

use App\Enums\RolePermission;
use App\Livewire\Notifications\NotificationBell;
use App\Models\Permission;
use App\Models\Role;
use App\Models\User;
use App\Services\Authorization\Role\RolePermissionCacheService;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Livewire\Livewire;
use Tests\TestCase;

class NotificationBellTest extends TestCase {

    use LazilyRefreshDatabase;

    protected function setUp(): void {
        parent::setUp();

        $this->withoutVite();
    }

    public function test_clicking_a_notification_marks_it_as_read_and_redirects_the_member_to_the_club(): void {
        $user = $this->userWithPermissions(RolePermission::CLUBS_VIEW);
        $club = $this->makeClub(['name' => 'Club Informatique']);
        $notificationId = $this->createNotification($user, $club->id);

        Livewire::actingAs($user)
            ->test(NotificationBell::class)
            ->call('openNotification', $notificationId)
            ->assertRedirect(route('clubs.show', $club));

        $this->assertNotNull(
            DB::table('notifications')->where('id', $notificationId)->value('read_at')
        );
    }

    public function test_clicking_a_membership_request_notification_redirects_the_manager_to_the_requests_page(): void {
        $manager = $this->userWithPermissions(
            RolePermission::CLUBS_VIEW,
            RolePermission::MEMBERSHIPS_VIEW,
        );
        $club = $this->makeClub(['name' => 'Club Informatique']);
        $notificationId = $this->createNotification($manager, $club->id);

        Livewire::actingAs($manager)
            ->test(NotificationBell::class)
            ->call('openNotification', $notificationId)
            ->assertRedirect(route('clubs.requests', $club));

        $this->assertNotNull(
            DB::table('notifications')->where('id', $notificationId)->value('read_at')
        );
    }

    public function test_clicking_a_workflow_notification_redirects_to_its_url(): void
    {
        $user = $this->userWithPermissions(RolePermission::RESERVATIONS_APPROVE);
        $notificationId = $this->createNotificationWithData($user, [
            'message' => 'Nouvelle réservation',
            'url' => route('reservations.validations'),
        ]);

        Livewire::actingAs($user)
            ->test(NotificationBell::class)
            ->call('openNotification', $notificationId)
            ->assertRedirect(route('reservations.validations'));

        $this->assertNotNull(
            DB::table('notifications')->where('id', $notificationId)->value('read_at')
        );
    }

    public function test_mark_all_as_read_marks_every_unread_notification_as_read(): void {
        $user = $this->userWithPermissions(RolePermission::CLUBS_VIEW);
        $club = $this->makeClub(['name' => 'Club Informatique']);
        $firstId = $this->createNotification($user, $club->id);
        $secondId = $this->createNotification($user, $club->id);

        Livewire::actingAs($user)
            ->test(NotificationBell::class)
            ->assertSet('unreadCount', 2)
            ->call('markAllAsRead')
            ->assertSet('unreadCount', 0);

        $this->assertSame(0, DB::table('notifications')
            ->whereIn('id', [$firstId, $secondId])
            ->whereNull('read_at')
            ->count());
    }

    private function createNotificationWithData(User $user, array $data): string
    {
        $id = (string) Str::uuid();

        DB::table('notifications')->insert([
            'id' => $id,
            'type' => 'App\\Notifications\\WorkflowNotification',
            'notifiable_type' => User::class,
            'notifiable_id' => $user->id,
            'data' => json_encode($data),
            'read_at' => null,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return $id;
    }

    private function createNotification(User $user, int $clubId): string {
        $id = (string) Str::uuid();

        DB::table('notifications')->insert([
            'id' => $id,
            'type' => 'App\\Notifications\\MembershipNotification',
            'notifiable_type' => User::class,
            'notifiable_id' => $user->id,
            'data' => json_encode([
                'message' => 'Nouvelle notification',
                'club_id' => $clubId,
                'club_name' => 'Club Informatique',
            ]),
            'read_at' => null,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return $id;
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
