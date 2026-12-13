<?php

namespace Tests\Feature\Livewire\Roles;

use App\Livewire\Roles\DeleteRole;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class DeleteRoleTest extends TestCase
{
    use LazilyRefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
    }

    public function test_delete_role_modal_is_rendered_with_cancel_and_confirm_actions(): void
    {
        $this->actingAs(User::factory()->create());

        $role = Role::create(['name' => 'moderator']);

        Livewire::test(DeleteRole::class, ['role' => $role])
            ->assertSee('Supprimer le rôle')
            ->assertSee('Annuler')
            ->assertSee('Êtes-vous sûr de vouloir supprimer le rôle')
            ->assertSee('moderator')
            ->assertSeeHtml('data-flux-modal-trigger')
            ->assertSeeHtml('data-modal="delete-role-'.$role->id.'"')
            ->assertSeeHtml('wire:click="delete"');
    }

    public function test_role_is_deleted_after_confirmation(): void
    {
        $this->actingAs(User::factory()->create());

        $role = Role::create(['name' => 'moderator']);

        Livewire::test(DeleteRole::class, ['role' => $role])
            ->call('delete')
            ->assertDispatched('toast-show', fn (string $name, array $params): bool => $params['slots']['heading'] === 'Rôle supprimé' && $params['slots']['text'] === 'Le rôle moderator a été supprimé.' && $params['dataset']['variant'] === 'success')
            ->assertDispatched('role-deleted');

        $this->assertDatabaseMissing('roles', ['id' => $role->id]);
    }

    public function test_role_with_users_is_not_deleted_and_a_warning_is_shown(): void
    {
        $this->actingAs(User::factory()->create());

        $role = Role::create(['name' => 'moderator']);
        User::factory()->create(['role_id' => $role->id]);

        Livewire::test(DeleteRole::class, ['role' => $role])
            ->call('delete')
            ->assertDispatched('toast-show', fn (string $name, array $params): bool => $params['slots']['heading'] === 'Suppression impossible' && $params['slots']['text'] === 'Le rôle moderator est attribué à des utilisateurs.' && $params['dataset']['variant'] === 'warning')
            ->assertNotDispatched('role-deleted');

        $this->assertDatabaseHas('roles', ['id' => $role->id]);
    }

    public function test_role_with_trashed_users_is_not_deleted_and_a_warning_is_shown(): void
    {
        $this->actingAs(User::factory()->create());

        $role = Role::create(['name' => 'moderator']);
        $trashedUser = User::factory()->create(['role_id' => $role->id]);
        $trashedUser->delete();

        Livewire::test(DeleteRole::class, ['role' => $role])
            ->call('delete')
            ->assertDispatched('toast-show', fn (string $name, array $params): bool => $params['slots']['heading'] === 'Suppression impossible' && $params['slots']['text'] === 'Le rôle moderator est attribué à des utilisateurs.' && $params['dataset']['variant'] === 'warning')
            ->assertNotDispatched('role-deleted');

        $this->assertDatabaseHas('roles', ['id' => $role->id]);
    }
}
