<?php

namespace Tests\Feature\Livewire\Users;

use App\Enums\RolePermission;
use App\Enums\UserRole;
use App\Livewire\Users\ShowUser;
use App\Models\Permission;
use App\Models\Role;
use App\Models\User;
use App\Services\Authorization\Role\RolePermissionCacheService;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Tests\TestCase;

class ShowUserTest extends TestCase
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

        $this->get(route('users.show', $user))->assertRedirect(route('login'));
    }

    public function test_administrators_can_see_a_users_details(): void
    {
        $administrator = $this->createAdministrator();

        $user = User::factory()->create([
            'first_name' => 'Ada',
            'last_name' => 'Lovelace',
            'email' => 'ada@example.com',
            'phone' => '+33123456789',
        ]);

        $this->actingAs($administrator)
            ->get(route('users.show', $user))
            ->assertOk()
            ->assertSee('Détails de l\'utilisateur', false)
            ->assertSee('Ada')
            ->assertSee('Lovelace')
            ->assertSee('AL')
            ->assertSee('ada@example.com')
            ->assertSee('+33123456789')
            ->assertSee($user->role->name)
            ->assertSee('Actif')
            ->assertSee('Vérifié');
    }

    public function test_inactive_and_unverified_users_are_displayed_as_such(): void
    {
        $administrator = $this->createAdministrator();

        $user = User::factory()->blocked()->unverified()->create();

        $this->actingAs($administrator)
            ->get(route('users.show', $user))
            ->assertOk()
            ->assertSee('Inactif')
            ->assertSee('Non vérifié');
    }

    public function test_a_missing_user_returns_a_not_found_response(): void
    {
        $administrator = $this->createAdministrator();

        $this->actingAs($administrator)
            ->get(route('users.show', ['user' => '00000000-0000-0000-0000-000000000000']))
            ->assertNotFound();
    }

    public function test_the_avatar_opens_in_a_new_browser_tab(): void
    {
        Storage::fake('public');

        $administrator = $this->createAdministrator();

        $user = User::factory()->create([
            'avatar' => 'avatars/ada.jpg',
        ]);

        $this->actingAs($administrator)
            ->get(route('users.show', $user))
            ->assertOk()
            ->assertSee('target="_blank"', false)
            ->assertSee('rel="noopener noreferrer"', false)
            ->assertSee($user->avatar_url, false);
    }

    public function test_the_component_loads_the_user_with_its_role_and_permissions(): void
    {
        $administrator = $this->createAdministrator();
        $user = User::factory()->create();

        Livewire::actingAs($administrator)
            ->test(ShowUser::class, ['user' => $user])
            ->assertSet('user.id', $user->id);
    }

    public function test_a_user_with_view_permission_can_see_a_profile_but_not_the_list(): void
    {
        $viewer = $this->userWithPermissions(RolePermission::USERS_VIEW);
        $user = User::factory()->create([
            'first_name' => 'Ada',
            'last_name' => 'Lovelace',
            'email' => 'ada@example.com',
            'phone' => '+33123456789',
        ]);

        $this->actingAs($viewer)
            ->get(route('users.show', $user))
            ->assertOk()
            ->assertSee('Ada')
            ->assertSee('Lovelace')
            ->assertSee($user->role->name)
            ->assertDontSee('ada@example.com')
            ->assertDontSee('+33123456789')
            ->assertDontSee('Vérification e-mail')
            ->assertDontSee('Compte créé le')
            ->assertDontSee('Retour');

        $this->actingAs($viewer)
            ->get(route('users.index'))
            ->assertForbidden();
    }

    public function test_a_user_without_view_permission_cannot_see_a_profile(): void
    {
        $viewer = User::factory()->create();
        $user = User::factory()->create();

        $this->actingAs($viewer)
            ->get(route('users.show', $user))
            ->assertForbidden();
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

    private function createAdministrator(): User
    {
        $role = Role::firstOrCreate(['name' => UserRole::ADMIN->value]);

        foreach ([
            RolePermission::USERS_VIEW,
            RolePermission::USERS_VIEW_ALL,
        ] as $permission) {
            $role->permissions()->syncWithoutDetaching([
                Permission::firstOrCreate(['name' => $permission->value])->id,
            ]);
        }

        app(RolePermissionCacheService::class)->forget($role);

        return User::factory()->admin()->create();
    }
}
