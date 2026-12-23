<?php

namespace Tests\Feature\Livewire\Filieres;

use App\Enums\RolePermission;
use App\Livewire\Filieres\CreateFiliere;
use App\Livewire\Filieres\DeleteFiliere;
use App\Livewire\Filieres\EditFiliere;
use App\Livewire\Filieres\IndexFiliere;
use App\Models\Filiere;
use App\Models\Permission;
use App\Models\Role;
use App\Models\Student;
use App\Models\User;
use App\Services\Authorization\Role\RolePermissionCacheService;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class IndexFiliereTest extends TestCase
{
    use LazilyRefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
    }

    public function test_guests_are_redirected_to_login(): void
    {
        $this->get(route('filieres.index'))->assertRedirect(route('login'));
    }

    public function test_authenticated_users_can_see_the_filieres_page(): void
    {
        $user = $this->userWithPermissions(RolePermission::FILIERES_VIEW);

        $this->actingAs($user)
            ->get(route('filieres.index'))
            ->assertOk()
            ->assertSee('Filières');
    }

    public function test_filieres_page_requires_the_filieres_view_permission(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get(route('filieres.index'))
            ->assertForbidden();

        Livewire::actingAs($user)
            ->test(IndexFiliere::class)
            ->assertForbidden();
    }

    public function test_filieres_are_displayed_with_students_count(): void
    {
        $user = $this->userWithPermissions(RolePermission::FILIERES_VIEW);

        $filiere = Filiere::create([
            'code' => 'GLSID',
            'name' => 'Génie du Logiciel et des Systèmes Informatiques Distribués',
        ]);

        Student::create([
            'user_id' => User::factory()->create()->id,
            'filiere_id' => $filiere->id,
        ]);

        Livewire::actingAs($user)
            ->test(IndexFiliere::class)
            ->assertSee('GLSID')
            ->assertSee('Génie du Logiciel')
            ->assertSee('1');
    }

    public function test_filieres_can_be_searched_by_code_or_name(): void
    {
        $user = $this->userWithPermissions(RolePermission::FILIERES_VIEW);

        Filiere::create(['code' => 'GLSID', 'name' => 'Génie Logiciel']);
        Filiere::create(['code' => 'BDCC', 'name' => 'Big Data et Cloud Computing']);

        Livewire::actingAs($user)
            ->test(IndexFiliere::class)
            ->set('search', 'GLSID')
            ->assertSee('GLSID')
            ->assertDontSee('BDCC')
            ->set('search', 'Big Data')
            ->assertSee('BDCC')
            ->assertDontSee('GLSID');
    }

    public function test_search_can_be_reset(): void
    {
        $user = $this->userWithPermissions(RolePermission::FILIERES_VIEW);

        Filiere::create(['code' => 'GLSID', 'name' => 'Génie Logiciel']);
        Filiere::create(['code' => 'BDCC', 'name' => 'Big Data et Cloud Computing']);

        Livewire::actingAs($user)
            ->test(IndexFiliere::class)
            ->set('search', 'GLSID')
            ->call('resetFilters')
            ->assertSet('search', '')
            ->assertSee('GLSID')
            ->assertSee('BDCC');
    }

    public function test_a_filiere_can_be_created_with_the_filieres_create_permission(): void
    {
        $user = $this->userWithPermissions(RolePermission::FILIERES_CREATE);

        Livewire::actingAs($user)
            ->test(CreateFiliere::class)
            ->set('form.name', 'Génie Logiciel')
            ->set('form.code', 'GLSID')
            ->set('form.description', 'Formation en génie logiciel.')
            ->call('save')
            ->assertHasNoErrors()
            ->assertDispatched('filiere-created');

        $this->assertDatabaseHas('filieres', [
            'code' => 'GLSID',
            'name' => 'Génie Logiciel',
            'description' => 'Formation en génie logiciel.',
        ]);
    }

    public function test_a_filiere_cannot_be_created_without_the_filieres_create_permission(): void
    {
        $user = $this->userWithPermissions(RolePermission::FILIERES_VIEW);

        Livewire::actingAs($user)
            ->test(CreateFiliere::class)
            ->set('form.name', 'Génie Logiciel')
            ->set('form.code', 'GLSID')
            ->call('save')
            ->assertForbidden();

        $this->assertDatabaseMissing('filieres', ['code' => 'GLSID']);
    }

    public function test_create_filiere_validation_errors_are_returned(): void
    {
        $user = $this->userWithPermissions(RolePermission::FILIERES_CREATE);

        Livewire::actingAs($user)
            ->test(CreateFiliere::class)
            ->set('form.name', '')
            ->set('form.code', '')
            ->call('save')
            ->assertHasErrors(['form.name', 'form.code']);

        $this->assertDatabaseCount('filieres', 0);
    }

    public function test_a_filiere_can_be_updated_with_the_filieres_update_permission(): void
    {
        $user = $this->userWithPermissions(RolePermission::FILIERES_UPDATE);
        $filiere = Filiere::create(['code' => 'GLSID', 'name' => 'Génie Logiciel']);

        Livewire::actingAs($user)
            ->test(EditFiliere::class)
            ->call('edit', $filiere->id)
            ->set('form.name', 'Génie Logiciel et Systèmes')
            ->set('form.description', 'Description mise à jour.')
            ->call('save')
            ->assertHasNoErrors()
            ->assertDispatched('filiere-updated');

        $this->assertDatabaseHas('filieres', [
            'id' => $filiere->id,
            'name' => 'Génie Logiciel et Systèmes',
            'description' => 'Description mise à jour.',
        ]);
    }

    public function test_a_filiere_cannot_be_updated_without_the_filieres_update_permission(): void
    {
        $user = $this->userWithPermissions(RolePermission::FILIERES_VIEW);
        $filiere = Filiere::create(['code' => 'GLSID', 'name' => 'Génie Logiciel']);

        Livewire::actingAs($user)
            ->test(EditFiliere::class)
            ->call('edit', $filiere->id)
            ->assertForbidden();
    }

    public function test_a_filiere_can_be_deleted_with_the_filieres_delete_permission(): void
    {
        $user = $this->userWithPermissions(RolePermission::FILIERES_DELETE);
        $filiere = Filiere::create(['code' => 'GLSID', 'name' => 'Génie Logiciel']);

        Livewire::actingAs($user)
            ->test(DeleteFiliere::class, ['filiere' => $filiere])
            ->call('delete')
            ->assertDispatched('filiere-deleted');

        $this->assertDatabaseMissing('filieres', ['id' => $filiere->id]);
    }

    public function test_a_filiere_cannot_be_deleted_without_the_filieres_delete_permission(): void
    {
        $user = $this->userWithPermissions(RolePermission::FILIERES_VIEW);
        $filiere = Filiere::create(['code' => 'GLSID', 'name' => 'Génie Logiciel']);

        Livewire::actingAs($user)
            ->test(DeleteFiliere::class, ['filiere' => $filiere])
            ->call('delete')
            ->assertForbidden();

        $this->assertDatabaseHas('filieres', ['id' => $filiere->id]);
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
