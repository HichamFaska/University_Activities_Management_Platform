<?php

namespace Tests\Feature\Livewire\Positions;

use App\Enums\RolePermission;
use App\Enums\UserRole;
use App\Livewire\Positions\CreatePosition;
use App\Livewire\Positions\DeletePosition;
use App\Livewire\Positions\EditPosition;
use App\Livewire\Positions\IndexPosition;
use App\Models\Permission;
use App\Models\Position;
use App\Models\Role;
use App\Models\User;
use App\Services\Authorization\Role\RolePermissionCacheService;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class PositionManagementTest extends TestCase {
    use LazilyRefreshDatabase;

    protected function setUp(): void {
        parent::setUp();

        $this->withoutVite();
    }

    public function test_guests_are_redirected_to_login(): void {
        $this->get(route('positions.index'))->assertRedirect(route('login'));
        $this->get(route('positions.create'))->assertRedirect(route('login'));
    }

    public function test_administrators_can_see_the_positions_page(): void {
        $this->actingAs($this->createAdministrator())
            ->get(route('positions.index'))
            ->assertOk()
            ->assertSee('Postes');
    }

    public function test_positions_are_displayed_with_their_information(): void {
        $administrator = $this->createAdministrator();

        Position::create([
            'name' => 'Président',
            'description' => 'Représente le club.',
        ]);

        Livewire::actingAs($administrator)
            ->test(IndexPosition::class)
            ->assertSee('Président')
            ->assertSee('Représente le club.');
    }

    public function test_an_administrator_can_create_a_position(): void {
        $administrator = $this->createAdministrator();

        Livewire::actingAs($administrator)
            ->test(CreatePosition::class)
            ->set('form.name', 'Secrétaire')
            ->set('form.description', 'Rédige les comptes rendus.')
            ->call('save')
            ->assertHasNoErrors();

        $this->assertDatabaseHas('positions', [
            'name' => 'Secrétaire',
            'description' => 'Rédige les comptes rendus.',
        ]);
    }

    public function test_the_position_name_must_be_unique(): void {
        $administrator = $this->createAdministrator();

        Position::create(['name' => 'Trésorier']);

        Livewire::actingAs($administrator)
            ->test(CreatePosition::class)
            ->set('form.name', 'Trésorier')
            ->call('save')
            ->assertHasErrors(['form.name' => 'unique']);
    }

    public function test_the_position_name_is_required(): void {
        $administrator = $this->createAdministrator();

        Livewire::actingAs($administrator)
            ->test(CreatePosition::class)
            ->set('form.name', '')
            ->call('save')
            ->assertHasErrors(['form.name' => 'required']);
    }

    public function test_an_administrator_can_update_a_position(): void {
        $administrator = $this->createAdministrator();

        $position = Position::create([
            'name' => 'Ancien poste',
            'description' => 'Ancienne description.',
        ]);

        Livewire::actingAs($administrator)
            ->test(EditPosition::class, ['position' => $position])
            ->set('form.name', 'Nouveau poste')
            ->set('form.description', 'Nouvelle description.')
            ->call('save')
            ->assertHasNoErrors();

        $position->refresh();

        $this->assertSame('Nouveau poste', $position->name);
        $this->assertSame('Nouvelle description.', $position->description);
    }

    public function test_deleting_an_unused_position_removes_its_permissions(): void {
        $administrator = $this->createAdministrator();

        $position = Position::create(['name' => 'Président']);
        $permission = Permission::create(['name' => 'clubs.view']);

        $position->permissions()->attach($permission);

        Livewire::actingAs($administrator)
            ->test(DeletePosition::class, ['position' => $position])
            ->call('delete')
            ->assertDispatched('position-deleted');

        $this->assertDatabaseMissing('positions', ['id' => $position->id]);
        $this->assertDatabaseMissing('permission_position', [
            'position_id' => $position->id,
        ]);
    }

    public function test_users_without_position_permissions_cannot_manage_positions(): void
    {
        $user = User::factory()->create();
        $position = Position::create(['name' => 'Président']);

        $this->actingAs($user)
            ->get(route('positions.index'))
            ->assertForbidden();

        $this->actingAs($user)
            ->get(route('positions.create'))
            ->assertForbidden();

        $this->actingAs($user)
            ->get(route('positions.edit', $position))
            ->assertForbidden();

        $this->actingAs($user)
            ->get(route('positions.permissions', $position))
            ->assertForbidden();

        Livewire::actingAs($user)
            ->test(DeletePosition::class, ['position' => $position])
            ->call('delete')
            ->assertForbidden();

        $this->assertDatabaseHas('positions', ['id' => $position->id]);
    }

    private function createAdministrator(): User {
        $role = Role::firstOrCreate(['name' => UserRole::ADMIN->value]);

        foreach ([
            RolePermission::POSITIONS_VIEW,
            RolePermission::POSITIONS_CREATE,
            RolePermission::POSITIONS_UPDATE,
            RolePermission::POSITIONS_DELETE,
            RolePermission::POSITIONS_ASSIGN_PERMISSIONS,
        ] as $permission) {
            $model = Permission::firstOrCreate(['name' => $permission->value]);
            $role->permissions()->syncWithoutDetaching([$model->id]);
        }

        app(RolePermissionCacheService::class)->forget($role);

        return User::factory()->admin()->create();
    }
}
