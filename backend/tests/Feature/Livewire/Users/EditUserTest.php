<?php

namespace Tests\Feature\Livewire\Users;

use App\Enums\RolePermission;
use App\Enums\UserRole;
use App\Livewire\Users\EditUser;
use App\Models\Permission;
use App\Models\Role;
use App\Models\User;
use App\Services\Authorization\Role\RolePermissionCacheService;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class EditUserTest extends TestCase
{
    use LazilyRefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
    }

    public function test_guests_are_redirected_to_login(): void
    {
        $user = User::factory()->create();

        $this->get(route('users.edit', $user))->assertRedirect(route('login'));
    }

    public function test_the_form_is_prefilled_with_the_user_information(): void
    {
        $administrator = $this->createAdministrator();

        $user = User::factory()->create([
            'first_name' => 'Ada',
            'last_name' => 'Lovelace',
            'email' => 'ada@example.com',
            'phone' => '+33123456789',
        ]);

        Livewire::actingAs($administrator)
            ->test(EditUser::class, ['user' => $user])
            ->assertSet('form.first_name', 'Ada')
            ->assertSet('form.last_name', 'Lovelace')
            ->assertSet('form.email', 'ada@example.com')
            ->assertSet('form.phone', '+33123456789');
    }

    public function test_an_administrator_can_update_a_user(): void
    {
        $administrator = $this->createAdministrator();
        $user = User::factory()->create();

        Livewire::actingAs($administrator)
            ->test(EditUser::class, ['user' => $user])
            ->set('form.first_name', 'Grace')
            ->set('form.last_name', 'Hopper')
            ->set('form.email', 'grace@example.com')
            ->set('form.phone', '+33987654321')
            ->call('save')
            ->assertHasNoErrors()
            ->assertDispatched('user-updated')
            ->assertDispatched(
                'toast-show',
                fn (string $name, array $params): bool => $params['slots']['heading'] === 'Utilisateur mis à jour'
                    && $params['dataset']['variant'] === 'success'
            );

        $user->refresh();

        $this->assertSame('Grace', $user->first_name);
        $this->assertSame('Hopper', $user->last_name);
        $this->assertSame('grace@example.com', $user->email);
        $this->assertSame('+33987654321', $user->phone);
    }

    public function test_the_email_must_remain_unique(): void
    {
        $administrator = $this->createAdministrator();
        $user = User::factory()->create(['email' => 'ada@example.com']);

        User::factory()->create(['email' => 'taken@example.com']);

        Livewire::actingAs($administrator)
            ->test(EditUser::class, ['user' => $user])
            ->set('form.email', 'taken@example.com')
            ->call('save')
            ->assertHasErrors(['form.email' => 'unique']);
    }

    public function test_the_current_email_is_ignored_by_the_unique_rule(): void
    {
        $administrator = $this->createAdministrator();
        $user = User::factory()->create(['email' => 'ada@example.com']);

        Livewire::actingAs($administrator)
            ->test(EditUser::class, ['user' => $user])
            ->set('form.email', 'ada@example.com')
            ->call('save')
            ->assertHasNoErrors();
    }

    public function test_required_fields_and_email_format_are_validated(): void
    {
        $administrator = $this->createAdministrator();
        $user = User::factory()->create();

        Livewire::actingAs($administrator)
            ->test(EditUser::class, ['user' => $user])
            ->set('form.first_name', '')
            ->set('form.last_name', '')
            ->set('form.email', 'not-an-email')
            ->call('save')
            ->assertHasErrors([
                'form.first_name' => 'required',
                'form.last_name' => 'required',
                'form.email' => 'email',
            ]);
    }

    public function test_the_phone_must_remain_unique(): void
    {
        $administrator = $this->createAdministrator();
        $user = User::factory()->create();
        $other = User::factory()->create(['phone' => 'taken-phone']);

        Livewire::actingAs($administrator)
            ->test(EditUser::class, ['user' => $user])
            ->set('form.phone', $other->phone)
            ->call('save')
            ->assertHasErrors(['form.phone' => 'unique']);
    }

    public function test_the_current_phone_is_ignored_by_the_unique_rule(): void
    {
        $administrator = $this->createAdministrator();
        $user = User::factory()->create(['phone' => '+33123456789']);

        Livewire::actingAs($administrator)
            ->test(EditUser::class, ['user' => $user])
            ->set('form.phone', '+33123456789')
            ->call('save')
            ->assertHasNoErrors();
    }

    public function test_an_empty_phone_does_not_trigger_the_unique_rule(): void
    {
        $administrator = $this->createAdministrator();
        $user = User::factory()->create();

        User::factory()->create(['phone' => null]);

        Livewire::actingAs($administrator)
            ->test(EditUser::class, ['user' => $user])
            ->set('form.phone', '')
            ->call('save')
            ->assertHasNoErrors();
    }

    public function test_an_empty_phone_is_stored_as_null(): void
    {
        $administrator = $this->createAdministrator();
        $user = User::factory()->create(['phone' => '+33123456789']);

        User::factory()->create(['phone' => '']);

        Livewire::actingAs($administrator)
            ->test(EditUser::class, ['user' => $user])
            ->set('form.phone', '')
            ->call('save')
            ->assertHasNoErrors();

        $this->assertNull($user->refresh()->phone);
    }

    private function createAdministrator(): User
    {
        $role = Role::firstOrCreate(['name' => UserRole::ADMIN->value]);

        foreach ([
            RolePermission::USERS_VIEW,
            RolePermission::USERS_UPDATE,
        ] as $permission) {
            $role->permissions()->syncWithoutDetaching([
                Permission::firstOrCreate(['name' => $permission->value])->id,
            ]);
        }

        app(RolePermissionCacheService::class)->forget($role);

        return User::factory()->admin()->create();
    }
}
