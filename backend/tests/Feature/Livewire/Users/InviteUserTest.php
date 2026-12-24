<?php

namespace Tests\Feature\Livewire\Users;

use App\Enums\RolePermission;
use App\Enums\UserRole;
use App\Livewire\Users\InviteUser;
use App\Mail\UserInvitationMail;
use App\Models\Permission;
use App\Models\Role;
use App\Models\User;
use App\Models\UserInvitation;
use App\Services\Authorization\Role\RolePermissionCacheService;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Livewire\Livewire;
use Tests\TestCase;

class InviteUserTest extends TestCase
{
    use LazilyRefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
        Mail::fake();
        $this->seed(RoleSeeder::class);
    }

    public function test_authorized_administrators_see_the_invite_modal_without_the_student_role(): void
    {
        $administrator = $this->userWithPermissions(
            RolePermission::USERS_CREATE,
            RolePermission::INVITATIONS_CREATE,
        );

        Livewire::actingAs($administrator)
            ->test(InviteUser::class)
            ->assertSee('Inviter un utilisateur')
            ->assertSee(UserRole::SPONSOR->value)
            ->assertDontSee(UserRole::USER->value);
    }

    public function test_users_without_create_permission_do_not_see_the_invite_trigger(): void
    {
        $user = User::factory()->create();

        Livewire::actingAs($user)
            ->test(InviteUser::class)
            ->assertDontSee('Inviter un utilisateur');
    }

    public function test_an_administrator_can_invite_a_non_student_user(): void
    {
        $administrator = $this->userWithPermissions(
            RolePermission::USERS_CREATE,
            RolePermission::INVITATIONS_CREATE,
        );
        $role = Role::where('name', UserRole::SPONSOR->value)->firstOrFail();

        Livewire::actingAs($administrator)
            ->test(InviteUser::class)
            ->set('form.first_name', 'Grace')
            ->set('form.last_name', 'Hopper')
            ->set('form.email', 'grace@example.com')
            ->set('form.role_id', $role->id)
            ->call('save')
            ->assertHasNoErrors()
            ->assertDispatched('user-updated')
            ->assertDispatched('toast-show');

        $user = User::where('email', 'grace@example.com')->firstOrFail();

        $this->assertSame('Grace', $user->first_name);
        $this->assertSame('Hopper', $user->last_name);
        $this->assertSame($role->id, $user->role_id);
        $this->assertFalse($user->isStudent());
        $this->assertTrue($user->is_active);
        $this->assertNull($user->email_verified_at);
        $this->assertNotEmpty($user->password);
        $this->assertFalse(Hash::check('', $user->password));
        $this->assertDatabaseCount('students', 0);

        $invitation = UserInvitation::where('user_id', $user->id)->firstOrFail();
        $this->assertTrue($invitation->isValid());

        Mail::assertQueued(UserInvitationMail::class, fn (UserInvitationMail $mail): bool => $mail->user->is($user));
    }

    public function test_empty_payload_fails_validation(): void
    {
        $administrator = $this->userWithPermissions(
            RolePermission::USERS_CREATE,
            RolePermission::INVITATIONS_CREATE,
        );

        Livewire::actingAs($administrator)
            ->test(InviteUser::class)
            ->call('save')
            ->assertHasErrors([
                'form.first_name' => 'required',
                'form.last_name' => 'required',
                'form.email' => 'required',
                'form.role_id' => 'required',
            ]);
    }

    public function test_the_student_role_cannot_be_selected(): void
    {
        $administrator = $this->userWithPermissions(
            RolePermission::USERS_CREATE,
            RolePermission::INVITATIONS_CREATE,
        );
        $studentRole = Role::where('name', UserRole::USER->value)->firstOrFail();

        Livewire::actingAs($administrator)
            ->test(InviteUser::class)
            ->set('form.first_name', 'Ada')
            ->set('form.last_name', 'Lovelace')
            ->set('form.email', 'ada@example.com')
            ->set('form.role_id', $studentRole->id)
            ->call('save')
            ->assertHasErrors(['form.role_id' => 'exists']);

        $this->assertDatabaseMissing('users', ['email' => 'ada@example.com']);
    }

    public function test_inviting_a_user_requires_the_user_create_permission(): void
    {
        $administrator = $this->userWithPermissions(RolePermission::INVITATIONS_CREATE);
        $role = Role::where('name', UserRole::SPONSOR->value)->firstOrFail();

        Livewire::actingAs($administrator)
            ->test(InviteUser::class)
            ->set('form.first_name', 'Grace')
            ->set('form.last_name', 'Hopper')
            ->set('form.email', 'grace@example.com')
            ->set('form.role_id', $role->id)
            ->call('save')
            ->assertForbidden();

        $this->assertDatabaseMissing('users', ['email' => 'grace@example.com']);
    }

    public function test_inviting_a_user_requires_the_invitation_permission(): void
    {
        $administrator = $this->userWithPermissions(RolePermission::USERS_CREATE);
        $role = Role::where('name', UserRole::SPONSOR->value)->firstOrFail();

        Livewire::actingAs($administrator)
            ->test(InviteUser::class)
            ->set('form.first_name', 'Grace')
            ->set('form.last_name', 'Hopper')
            ->set('form.email', 'grace@example.com')
            ->set('form.role_id', $role->id)
            ->call('save')
            ->assertForbidden();

        $this->assertDatabaseMissing('users', ['email' => 'grace@example.com']);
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
