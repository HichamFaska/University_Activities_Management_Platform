<?php

namespace Tests\Feature\Livewire\Positions;

use App\Livewire\Positions\ManagePositionPermissions;
use App\Models\Permission;
use App\Models\Position;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class ManagePositionPermissionsTest extends TestCase {
    use LazilyRefreshDatabase;

    protected function setUp(): void {
        parent::setUp();

        $this->withoutVite();
    }

    public function test_guests_are_redirected_to_login(): void {
        $position = Position::create(['name' => 'Président']);

        $this->get(route('positions.permissions', $position))
            ->assertRedirect(route('login'));
    }

    public function test_available_permissions_are_displayed(): void {
        $position = Position::create(['name' => 'Président']);

        Permission::create(['name' => 'users.view']);
        Permission::create(['name' => 'users.create']);

        Livewire::test(ManagePositionPermissions::class, ['position' => $position])
            ->assertSee('Permissions du poste')
            ->assertSee('Président')
            ->assertSee('Voir les utilisateurs')
            ->assertSee('Créer un utilisateur');
    }

    public function test_assigned_permissions_are_loaded(): void {
        $position = Position::create(['name' => 'Président']);
        $view = Permission::create(['name' => 'users.view']);
        Permission::create(['name' => 'users.create']);

        $position->permissions()->sync([$view->id]);

        Livewire::test(ManagePositionPermissions::class, ['position' => $position])
            ->assertSet('form.permissions', [(string) $view->id]);
    }

    public function test_permissions_can_be_attributed(): void {
        $position = Position::create(['name' => 'Président']);
        $view = Permission::create(['name' => 'users.view']);
        $create = Permission::create(['name' => 'users.create']);

        $position->permissions()->sync([$view->id]);

        Livewire::test(ManagePositionPermissions::class, ['position' => $position])
            ->set('form.permissions', [(string) $view->id, (string) $create->id])
            ->call('save')
            ->assertHasNoErrors()
            ->assertDispatched('position-permissions-updated');

        $this->assertDatabaseHas('permission_position', [
            'position_id' => $position->id,
            'permission_id' => $create->id,
        ]);
    }

    public function test_permissions_can_be_removed(): void {
        $position = Position::create(['name' => 'Président']);
        $view = Permission::create(['name' => 'users.view']);
        $create = Permission::create(['name' => 'users.create']);

        $position->permissions()->sync([$view->id, $create->id]);

        Livewire::test(ManagePositionPermissions::class, ['position' => $position])
            ->set('form.permissions', [(string) $view->id])
            ->call('save')
            ->assertHasNoErrors();

        $this->assertDatabaseHas('permission_position', [
            'position_id' => $position->id,
            'permission_id' => $view->id,
        ]);

        $this->assertDatabaseMissing('permission_position', [
            'position_id' => $position->id,
            'permission_id' => $create->id,
        ]);
    }

    public function test_unknown_permission_is_rejected_and_existing_permissions_are_kept(): void {
        $position = Position::create(['name' => 'Président']);
        $view = Permission::create(['name' => 'users.view']);

        $position->permissions()->sync([$view->id]);

        Livewire::test(ManagePositionPermissions::class, ['position' => $position])
            ->set('form.permissions', [(string) $view->id, 999999])
            ->call('save')
            ->assertHasErrors('form.permissions.1');

        $this->assertDatabaseHas('permission_position', [
            'position_id' => $position->id,
            'permission_id' => $view->id,
        ]);

        $this->assertDatabaseCount('permission_position', 1);
    }
}
