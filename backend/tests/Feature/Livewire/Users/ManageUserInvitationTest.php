<?php

namespace Tests\Feature\Livewire\Users;

use App\Enums\RolePermission;
use App\Livewire\Users\ShowUser;
use App\Mail\UserInvitationMail;
use App\Models\Permission;
use App\Models\Role;
use App\Models\User;
use App\Models\UserInvitation;
use App\Services\Authorization\Role\RolePermissionCacheService;
use App\Services\UserInvitationService;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Livewire\Livewire;
use Tests\TestCase;

class ManageUserInvitationTest extends TestCase
{
    use LazilyRefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
        Mail::fake();
    }

    public function test_an_authorized_administrator_can_resend_an_invitation(): void
    {
        $administrator = $this->userWithPermissions(
            RolePermission::USERS_VIEW,
            RolePermission::INVITATIONS_CREATE,
        );
        $user = User::factory()->unverified()->create(['is_student' => false]);

        Livewire::actingAs($administrator)
            ->test(ShowUser::class, ['user' => $user])
            ->assertSee('Inviter')
            ->call('resendInvitation')
            ->assertHasNoErrors();

        $invitation = UserInvitation::where('user_id', $user->id)->firstOrFail();
        $this->assertTrue($invitation->isValid());
        Mail::assertQueued(UserInvitationMail::class, fn (UserInvitationMail $mail): bool => $mail->user->is($user));
    }

    public function test_resending_an_invitation_replaces_the_previous_one(): void
    {
        $administrator = $this->userWithPermissions(
            RolePermission::USERS_VIEW,
            RolePermission::INVITATIONS_CREATE,
        );
        $user = User::factory()->unverified()->create(['is_student' => false]);
        $oldToken = app(UserInvitationService::class)->invite($user);

        Livewire::actingAs($administrator)
            ->test(ShowUser::class, ['user' => $user])
            ->call('resendInvitation');

        $this->assertDatabaseCount('user_invitations', 1);
        $this->assertNull(app(UserInvitationService::class)->findValid($oldToken));
    }

    public function test_an_authorized_administrator_can_revoke_an_invitation(): void
    {
        $administrator = $this->userWithPermissions(
            RolePermission::USERS_VIEW,
            RolePermission::INVITATIONS_CREATE,
        );
        $user = User::factory()->unverified()->create(['is_student' => false]);
        $token = app(UserInvitationService::class)->invite($user);

        Livewire::actingAs($administrator)
            ->test(ShowUser::class, ['user' => $user])
            ->assertSee('Révoquer')
            ->call('revokeInvitation')
            ->assertHasNoErrors();

        $this->assertNotNull(UserInvitation::firstOrFail()->used_at);
        $this->assertNull(app(UserInvitationService::class)->findValid($token));
    }

    public function test_a_user_without_invitation_permission_cannot_resend_or_revoke(): void
    {
        $viewer = $this->userWithPermissions(RolePermission::USERS_VIEW);
        $user = User::factory()->unverified()->create(['is_student' => false]);
        app(UserInvitationService::class)->invite($user);

        Livewire::actingAs($viewer)
            ->test(ShowUser::class, ['user' => $user])
            ->assertDontSee('Renvoyer l\'invitation')
            ->assertDontSee('Révoquer')
            ->call('resendInvitation')
            ->assertForbidden();
    }

    public function test_an_already_verified_user_cannot_be_invited_again_from_the_page(): void
    {
        $administrator = $this->userWithPermissions(
            RolePermission::USERS_VIEW,
            RolePermission::INVITATIONS_CREATE,
        );
        $user = User::factory()->create(['is_student' => false]);

        Livewire::actingAs($administrator)
            ->test(ShowUser::class, ['user' => $user])
            ->assertDontSee('Invitation')
            ->call('resendInvitation');

        $this->assertDatabaseCount('user_invitations', 0);
        Mail::assertNothingQueued();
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
