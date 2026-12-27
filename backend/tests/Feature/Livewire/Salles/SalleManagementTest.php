<?php

namespace Tests\Feature\Livewire\Salles;

use App\Enums\RolePermission;
use App\Enums\SalleType;
use App\Livewire\Salles\CreateSalle;
use App\Livewire\Salles\DeleteSalle;
use App\Livewire\Salles\EditSalle;
use App\Livewire\Salles\IndexSalle;
use App\Livewire\Salles\ShowSalle;
use App\Models\Permission;
use App\Models\Role;
use App\Models\Salle;
use App\Models\User;
use App\Services\Authorization\Role\RolePermissionCacheService;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class SalleManagementTest extends TestCase
{
    use LazilyRefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
    }

    public function test_guests_are_redirected_to_login(): void
    {
        $this->get(route('salles.index'))->assertRedirect(route('login'));
    }

    public function test_salles_page_requires_the_salles_view_permission(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get(route('salles.index'))
            ->assertForbidden();

        Livewire::actingAs($user)
            ->test(IndexSalle::class)
            ->assertForbidden();
    }

    public function test_authenticated_users_can_see_the_salles_page(): void
    {
        $user = $this->userWithPermissions(RolePermission::SALLES_VIEW);

        $this->actingAs($user)
            ->get(route('salles.index'))
            ->assertOk()
            ->assertSee('Salles');
    }

    public function test_salles_are_displayed_and_can_be_filtered(): void
    {
        $user = $this->userWithPermissions(RolePermission::SALLES_VIEW);

        Salle::create([
            'name' => 'Amphithéâtre 1',
            'code' => 'AMPHI-1',
            'type' => SalleType::AMPHI->value,
            'capacity' => 200,
            'is_available' => true,
        ]);

        Salle::create([
            'name' => 'Laboratoire Info',
            'code' => 'LAB-INFO',
            'type' => SalleType::LABORATOIRE->value,
            'capacity' => 30,
            'is_available' => false,
        ]);

        Livewire::actingAs($user)
            ->test(IndexSalle::class)
            ->assertSee('Amphithéâtre 1')
            ->assertSee('Laboratoire Info')
            ->set('search', 'AMPHI-1')
            ->assertSee('Amphithéâtre 1')
            ->assertDontSee('Laboratoire Info')
            ->set('search', '')
            ->set('type', SalleType::LABORATOIRE->value)
            ->assertSee('Laboratoire Info')
            ->assertDontSee('Amphithéâtre 1')
            ->call('resetFilters')
            ->assertSet('search', '')
            ->assertSet('type', '');
    }

    public function test_salles_can_be_filtered_by_availability(): void
    {
        $user = $this->userWithPermissions(RolePermission::SALLES_VIEW);

        Salle::create([
            'name' => 'Salle disponible',
            'code' => 'DISPO',
            'type' => SalleType::SALLE_COURS->value,
            'capacity' => 40,
            'is_available' => true,
        ]);

        Salle::create([
            'name' => 'Salle indisponible',
            'code' => 'INDISPO',
            'type' => SalleType::SALLE_COURS->value,
            'capacity' => 40,
            'is_available' => false,
        ]);

        Livewire::actingAs($user)
            ->test(IndexSalle::class)
            ->set('isAvailable', '1')
            ->assertSee('Salle disponible')
            ->assertDontSee('Salle indisponible')
            ->set('isAvailable', '0')
            ->assertSee('Salle indisponible')
            ->assertDontSee('Salle disponible')
            ->set('isAvailable', '')
            ->assertSee('Salle disponible')
            ->assertSee('Salle indisponible');
    }

    public function test_actions_are_only_visible_to_users_who_can_manage_salles(): void
    {
        Salle::create([
            'name' => 'Salle A',
            'type' => SalleType::SALLE_COURS->value,
            'capacity' => 40,
            'is_available' => true,
        ]);

        $viewer = $this->userWithPermissions(RolePermission::SALLES_VIEW);
        $editor = $this->userWithPermissions(RolePermission::SALLES_VIEW, RolePermission::SALLES_UPDATE);

        Livewire::actingAs($viewer)
            ->test(IndexSalle::class)
            ->assertSee('Salle A')
            ->assertDontSee('Modifier la salle');

        Livewire::actingAs($editor)
            ->test(IndexSalle::class)
            ->assertSee('Salle A')
            ->assertSee('Modifier la salle');
    }

    public function test_a_salle_can_be_created_with_the_salles_create_permission(): void
    {
        $user = $this->userWithPermissions(RolePermission::SALLES_CREATE);

        Livewire::actingAs($user)
            ->test(CreateSalle::class)
            ->set('form.name', 'Salle A')
            ->set('form.code', 'SALLE-A')
            ->set('form.type', SalleType::SALLE_COURS->value)
            ->set('form.capacity', '40')
            ->set('form.location', 'Bâtiment A')
            ->set('form.description', 'Salle équipée.')
            ->call('save')
            ->assertHasNoErrors()
            ->assertDispatched('salle-created')
            ->assertRedirect(route('salles.index'));

        $this->assertDatabaseHas('salles', [
            'name' => 'Salle A',
            'code' => 'SALLE-A',
            'type' => SalleType::SALLE_COURS->value,
            'capacity' => 40,
            'location' => 'Bâtiment A',
            'description' => 'Salle équipée.',
        ]);
    }

    public function test_a_salle_can_be_created_without_a_capacity(): void
    {
        $user = $this->userWithPermissions(RolePermission::SALLES_CREATE);

        Livewire::actingAs($user)
            ->test(CreateSalle::class)
            ->set('form.name', 'Salle sans capacité')
            ->set('form.type', SalleType::SALLE_COURS->value)
            ->set('form.capacity', '')
            ->call('save')
            ->assertHasNoErrors()
            ->assertDispatched('salle-created');

        $this->assertDatabaseHas('salles', [
            'name' => 'Salle sans capacité',
            'capacity' => null,
        ]);
    }

    public function test_a_salle_cannot_be_created_without_the_salles_create_permission(): void
    {
        $user = $this->userWithPermissions(RolePermission::SALLES_VIEW);

        Livewire::actingAs($user)
            ->test(CreateSalle::class)
            ->set('form.name', 'Salle A')
            ->set('form.type', SalleType::SALLE_COURS->value)
            ->set('form.capacity', '40')
            ->call('save')
            ->assertForbidden();

        $this->assertDatabaseCount('salles', 0);
    }

    public function test_create_salle_validation_errors_are_returned(): void
    {
        $user = $this->userWithPermissions(RolePermission::SALLES_CREATE);

        Livewire::actingAs($user)
            ->test(CreateSalle::class)
            ->set('form.name', '')
            ->set('form.type', '')
            ->set('form.capacity', '0')
            ->call('save')
            ->assertHasErrors(['form.name', 'form.type', 'form.capacity']);

        $this->assertDatabaseCount('salles', 0);
    }

    public function test_a_salle_can_be_shown_with_the_salles_view_permission(): void
    {
        $user = $this->userWithPermissions(RolePermission::SALLES_VIEW);
        $salle = Salle::create([
            'name' => 'Salle A',
            'type' => SalleType::SALLE_COURS->value,
            'capacity' => 40,
        ]);

        Livewire::actingAs($user)
            ->test(ShowSalle::class, ['salle' => $salle])
            ->assertSee('Salle A');

        $this->actingAs($user)
            ->get(route('salles.show', $salle))
            ->assertOk();
    }

    public function test_a_salle_can_be_updated_with_the_salles_update_permission(): void
    {
        $user = $this->userWithPermissions(RolePermission::SALLES_UPDATE);
        $salle = Salle::create([
            'name' => 'Salle A',
            'type' => SalleType::SALLE_COURS->value,
            'capacity' => 40,
        ]);

        Livewire::actingAs($user)
            ->test(EditSalle::class, ['salle' => $salle])
            ->set('form.name', 'Salle B')
            ->set('form.capacity', '60')
            ->set('form.is_available', false)
            ->call('save')
            ->assertHasNoErrors()
            ->assertDispatched('salle-updated')
            ->assertNoRedirect();

        $this->assertDatabaseHas('salles', [
            'id' => $salle->id,
            'name' => 'Salle B',
            'capacity' => 60,
            'is_available' => false,
        ]);
    }

    public function test_a_salle_cannot_be_updated_without_the_salles_update_permission(): void
    {
        $user = $this->userWithPermissions(RolePermission::SALLES_VIEW);
        $salle = Salle::create([
            'name' => 'Salle A',
            'type' => SalleType::SALLE_COURS->value,
            'capacity' => 40,
        ]);

        Livewire::actingAs($user)
            ->test(EditSalle::class, ['salle' => $salle])
            ->assertForbidden();

        $this->actingAs($user)
            ->get(route('salles.edit', $salle))
            ->assertForbidden();
    }

    public function test_availability_can_only_be_toggled_with_the_salles_update_permission(): void
    {
        $viewer = $this->userWithPermissions(RolePermission::SALLES_VIEW);
        $editor = $this->userWithPermissions(RolePermission::SALLES_UPDATE, RolePermission::SALLES_VIEW);
        $salle = Salle::create([
            'name' => 'Salle A',
            'type' => SalleType::SALLE_COURS->value,
            'capacity' => 40,
            'is_available' => true,
        ]);

        Livewire::actingAs($viewer)
            ->test(ShowSalle::class, ['salle' => $salle])
            ->call('toggleAvailability')
            ->assertForbidden();

        $this->assertTrue($salle->fresh()->is_available);

        Livewire::actingAs($editor)
            ->test(ShowSalle::class, ['salle' => $salle])
            ->call('toggleAvailability');

        $this->assertFalse($salle->fresh()->is_available);
    }

    public function test_a_salle_can_be_deleted_with_the_salles_delete_permission(): void
    {
        $user = $this->userWithPermissions(RolePermission::SALLES_DELETE);
        $salle = Salle::create([
            'name' => 'Salle A',
            'type' => SalleType::SALLE_COURS->value,
            'capacity' => 40,
        ]);

        Livewire::actingAs($user)
            ->test(DeleteSalle::class, ['salle' => $salle])
            ->call('delete')
            ->assertDispatched('salle-deleted');

        $this->assertSoftDeleted('salles', ['id' => $salle->id]);
    }

    public function test_a_salle_cannot_be_deleted_without_the_salles_delete_permission(): void
    {
        $user = $this->userWithPermissions(RolePermission::SALLES_VIEW);
        $salle = Salle::create([
            'name' => 'Salle A',
            'type' => SalleType::SALLE_COURS->value,
            'capacity' => 40,
        ]);

        Livewire::actingAs($user)
            ->test(DeleteSalle::class, ['salle' => $salle])
            ->call('delete')
            ->assertForbidden();

        $this->assertDatabaseHas('salles', ['id' => $salle->id, 'deleted_at' => null]);
    }

    private function userWithPermissions(RolePermission ...$permissions): User
    {
        $role = Role::create(['name' => 'Rôle '.uniqid()]);

        foreach ($permissions as $permission) {
            $model = Permission::firstOrCreate(['name' => $permission->value]);
            $role->permissions()->attach($model);
        }

        app(RolePermissionCacheService::class)->forget($role);

        return User::factory()->create(['role_id' => $role->id]);
    }
}
