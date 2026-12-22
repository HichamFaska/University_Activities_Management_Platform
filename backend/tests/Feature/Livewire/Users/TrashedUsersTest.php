<?php

namespace Tests\Feature\Livewire\Users;

use App\Enums\RolePermission;
use App\Enums\UserRole;
use App\Livewire\Users\TrashedUsers;
use App\Models\Permission;
use App\Models\Role;
use App\Models\User;
use App\Services\Authorization\Role\RolePermissionCacheService;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Tests\TestCase;

class TrashedUsersTest extends TestCase
{
    use LazilyRefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
    }

    public function test_guests_are_redirected_to_login(): void
    {
        $this->get(route('users.trash'))->assertRedirect(route('login'));
    }

    public function test_administrators_can_see_the_trash_page(): void
    {
        $this->actingAs($this->createAdministrator())
            ->get(route('users.trash'))
            ->assertOk()
            ->assertSee('Corbeille');
    }

    public function test_only_trashed_users_are_displayed(): void
    {
        $administrator = $this->createAdministrator();

        User::factory()->create([
            'first_name' => 'Ada',
            'last_name' => 'Lovelace',
        ]);

        User::factory()->create([
            'first_name' => 'Grace',
            'last_name' => 'Hopper',
        ])->delete();

        Livewire::actingAs($administrator)
            ->test(TrashedUsers::class)
            ->assertSee('Grace Hopper')
            ->assertDontSee('Ada Lovelace');
    }

    public function test_trashed_users_can_be_searched(): void
    {
        $administrator = $this->createAdministrator();

        User::factory()->create([
            'first_name' => 'Grace',
            'last_name' => 'Hopper',
            'email' => 'grace@example.com',
        ])->delete();

        User::factory()->create([
            'first_name' => 'Ada',
            'last_name' => 'Lovelace',
            'email' => 'ada@example.com',
        ])->delete();

        Livewire::actingAs($administrator)
            ->test(TrashedUsers::class)
            ->set('search', 'ada@example')
            ->assertSee('Ada Lovelace')
            ->assertDontSee('Grace Hopper');
    }

    public function test_an_administrator_can_restore_a_trashed_user(): void
    {
        $administrator = $this->createAdministrator();

        $user = User::factory()->create([
            'first_name' => 'Grace',
            'last_name' => 'Hopper',
        ]);

        $user->delete();

        Livewire::actingAs($administrator)
            ->test(TrashedUsers::class)
            ->call('restore', $user->uuid)
            ->assertDispatched('user-restored')
            ->assertDispatched('user-updated')
            ->assertDispatched(
                'toast-show',
                fn (string $name, array $params): bool => $params['slots']['heading'] === 'Utilisateur restauré'
                    && $params['dataset']['variant'] === 'success'
            )
            ->assertDontSee('Grace Hopper');

        $this->assertNotSoftDeleted('users', ['id' => $user->id]);
    }

    public function test_a_restored_user_is_visible_in_the_users_list_again(): void
    {
        $administrator = $this->createAdministrator();

        $user = User::factory()->create([
            'first_name' => 'Grace',
            'last_name' => 'Hopper',
        ]);

        $user->delete();

        Livewire::actingAs($administrator)
            ->test(TrashedUsers::class)
            ->call('restore', $user->uuid);

        $this->get(route('users.index'))
            ->assertOk()
            ->assertSee('Grace Hopper');
    }

    public function test_an_administrator_can_permanently_delete_a_trashed_user(): void
    {
        Storage::fake('public');

        $administrator = $this->createAdministrator();

        Storage::disk('public')->put('avatars/ada.jpg', 'avatar');

        $user = User::factory()->create([
            'first_name' => 'Ada',
            'last_name' => 'Lovelace',
            'avatar' => 'avatars/ada.jpg',
        ]);

        $user->delete();

        Livewire::actingAs($administrator)
            ->test(TrashedUsers::class)
            ->call('forceDelete', $user->uuid)
            ->assertDispatched('user-restored')
            ->assertDispatched('user-updated')
            ->assertDispatched(
                'toast-show',
                fn (string $name, array $params): bool => $params['slots']['heading'] === 'Utilisateur supprimé définitivement'
                    && $params['dataset']['variant'] === 'success'
            )
            ->assertDontSee('Ada Lovelace');

        $this->assertDatabaseMissing('users', ['id' => $user->id]);
        Storage::disk('public')->assertMissing('avatars/ada.jpg');
    }

    private function createAdministrator(): User
    {
        $role = Role::firstOrCreate(['name' => UserRole::ADMIN->value]);

        foreach ([
            RolePermission::USERS_VIEW,
            RolePermission::USERS_VIEW_ALL,
            RolePermission::USERS_DELETE,
        ] as $permission) {
            $role->permissions()->syncWithoutDetaching([
                Permission::firstOrCreate(['name' => $permission->value])->id,
            ]);
        }

        app(RolePermissionCacheService::class)->forget($role);

        return User::factory()->admin()->create();
    }
}
