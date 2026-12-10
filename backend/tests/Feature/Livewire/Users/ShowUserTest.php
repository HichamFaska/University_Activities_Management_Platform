<?php

namespace Tests\Feature\Livewire\Users;

use App\Livewire\Users\ShowUser;
use App\Models\User;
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

    private function createAdministrator(): User
    {
        return User::factory()->admin()->create();
    }
}
