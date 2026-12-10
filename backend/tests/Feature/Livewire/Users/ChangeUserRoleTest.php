<?php

namespace Tests\Feature\Livewire\Users;

use App\Enums\UserRole;
use App\Livewire\Users\ChangeUserRole;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class ChangeUserRoleTest extends TestCase
{
    use LazilyRefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
    }

    public function test_the_current_role_is_prefilled(): void
    {
        $administrator = $this->createAdministrator();
        $user = User::factory()->create();

        Livewire::actingAs($administrator)
            ->test(ChangeUserRole::class, ['user' => $user])
            ->assertSet('form.roleId', $user->role_id);
    }

    public function test_an_administrator_can_change_a_users_role_after_confirmation(): void
    {
        $administrator = $this->createAdministrator();
        $user = User::factory()->create();
        $newRole = Role::firstOrCreate(['name' => UserRole::ADE->value]);

        $component = Livewire::actingAs($administrator)
            ->test(ChangeUserRole::class, ['user' => $user])
            ->set('form.roleId', $newRole->id)
            ->call('confirm')
            ->assertHasNoErrors();

        $this->assertNotSame($newRole->id, $user->fresh()->role_id);

        $component
            ->set('form.confirmation', $user->full_name)
            ->call('save')
            ->assertHasNoErrors()
            ->assertDispatched('user-updated')
            ->assertDispatched(
                'toast-show',
                fn (string $name, array $params): bool => $params['slots']['heading'] === 'Rôle modifié'
                    && $params['dataset']['variant'] === 'success'
            );

        $this->assertSame($newRole->id, $user->fresh()->role_id);
    }

    public function test_the_role_change_is_not_applied_with_an_incorrect_confirmation(): void
    {
        $administrator = $this->createAdministrator();
        $user = User::factory()->create();
        $newRole = Role::firstOrCreate(['name' => UserRole::ADE->value]);

        Livewire::actingAs($administrator)
            ->test(ChangeUserRole::class, ['user' => $user])
            ->set('form.roleId', $newRole->id)
            ->call('confirm')
            ->set('form.confirmation', 'Mauvais nom')
            ->call('save')
            ->assertHasErrors(['form.confirmation']);

        $this->assertNotSame($newRole->id, $user->fresh()->role_id);
    }

    public function test_the_confirmation_is_required(): void
    {
        $administrator = $this->createAdministrator();
        $user = User::factory()->create();
        $newRole = Role::firstOrCreate(['name' => UserRole::ADE->value]);

        Livewire::actingAs($administrator)
            ->test(ChangeUserRole::class, ['user' => $user])
            ->set('form.roleId', $newRole->id)
            ->call('confirm')
            ->set('form.confirmation', '')
            ->call('save')
            ->assertHasErrors(['form.confirmation' => 'required']);

        $this->assertNotSame($newRole->id, $user->fresh()->role_id);
    }

    public function test_a_role_is_required(): void
    {
        $administrator = $this->createAdministrator();
        $user = User::factory()->create();

        Livewire::actingAs($administrator)
            ->test(ChangeUserRole::class, ['user' => $user])
            ->set('form.roleId', null)
            ->call('confirm')
            ->assertHasErrors(['form.roleId' => 'required']);
    }

    public function test_the_selected_role_must_exist(): void
    {
        $administrator = $this->createAdministrator();
        $user = User::factory()->create();

        Livewire::actingAs($administrator)
            ->test(ChangeUserRole::class, ['user' => $user])
            ->set('form.roleId', 9999)
            ->call('confirm')
            ->assertHasErrors(['form.roleId' => 'exists']);
    }

    private function createAdministrator(): User
    {
        return User::factory()->admin()->create();
    }
}
