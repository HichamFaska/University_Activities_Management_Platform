<?php

namespace Tests\Feature\Livewire\Auth;

use App\Livewire\Auth\Register;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Livewire\Livewire;
use Tests\Feature\Auth\AuthTestCase;

class RegisterTest extends AuthTestCase
{
    public function test_register_page_renders_for_guests(): void
    {
        $this->get(route('register'))
            ->assertOk()
            ->assertSee('Créer un compte');
    }

    public function test_register_page_redirects_authenticated_users_to_dashboard(): void
    {
        $this->actingAs($this->createUser())
            ->get(route('register'))
            ->assertRedirect(route('dashboard'));
    }

    public function test_valid_data_creates_a_user_with_the_default_role_and_redirects_to_login(): void
    {
        $this->seedRoles();

        Livewire::test(Register::class)
            ->set('form.first_name', 'Ada')
            ->set('form.last_name', 'Lovelace')
            ->set('form.email', 'ada@example.com')
            ->set('form.password', 'Secret123!')
            ->set('form.password_confirmation', 'Secret123!')
            ->call('register')
            ->assertHasNoErrors()
            ->assertDispatched('toast-show')
            ->assertRedirect(route('login'));

        $user = User::where('email', 'ada@example.com')->firstOrFail();

        $this->assertSame('Ada', $user->first_name);
        $this->assertSame('Lovelace', $user->last_name);
        $this->assertSame('Utilisateur', $user->role->name);
        $this->assertTrue($user->isStudent());
        $this->assertTrue($user->is_active);
        $this->assertTrue(Hash::check('Secret123!', $user->password));
        $this->assertDatabaseHas('users', ['email' => 'ada@example.com']);
        $this->assertGuest();
    }

    public function test_registration_does_not_log_the_user_in(): void
    {
        $this->seedRoles();

        Livewire::test(Register::class)
            ->set('form.first_name', 'Grace')
            ->set('form.last_name', 'Hopper')
            ->set('form.email', 'grace@example.com')
            ->set('form.password', 'Secret123!')
            ->set('form.password_confirmation', 'Secret123!')
            ->call('register')
            ->assertRedirect(route('login'));

        $this->assertGuest();
    }

    public function test_empty_payload_fails_validation(): void
    {
        Livewire::test(Register::class)
            ->call('register')
            ->assertHasErrors([
                'form.first_name' => 'required',
                'form.last_name' => 'required',
                'form.email' => 'required',
                'form.password' => 'required',
            ]);

        $this->assertDatabaseCount('users', 0);
    }

    public function test_invalid_email_fails_validation(): void
    {
        Livewire::test(Register::class)
            ->set('form.first_name', 'Ada')
            ->set('form.last_name', 'Lovelace')
            ->set('form.email', 'not-an-email')
            ->set('form.password', 'Secret123!')
            ->set('form.password_confirmation', 'Secret123!')
            ->call('register')
            ->assertHasErrors(['form.email' => 'email']);

        $this->assertDatabaseCount('users', 0);
    }

    public function test_already_used_email_fails_validation(): void
    {
        $this->createUser(['email' => 'ada@example.com']);

        Livewire::test(Register::class)
            ->set('form.first_name', 'Ada')
            ->set('form.last_name', 'Lovelace')
            ->set('form.email', 'ada@example.com')
            ->set('form.password', 'Secret123!')
            ->set('form.password_confirmation', 'Secret123!')
            ->call('register')
            ->assertHasErrors(['form.email' => 'Cette adresse e-mail est déjà utilisée.']);

        $this->assertDatabaseCount('users', 1);
    }

    public function test_weak_password_fails_validation(): void
    {
        Livewire::test(Register::class)
            ->set('form.first_name', 'Ada')
            ->set('form.last_name', 'Lovelace')
            ->set('form.email', 'ada@example.com')
            ->set('form.password', 'short')
            ->set('form.password_confirmation', 'short')
            ->call('register')
            ->assertHasErrors(['form.password' => 'Le mot de passe doit contenir au moins 8 caractères.']);

        $this->assertDatabaseCount('users', 0);
    }

    public function test_mismatched_password_confirmation_fails_validation(): void
    {
        Livewire::test(Register::class)
            ->set('form.first_name', 'Ada')
            ->set('form.last_name', 'Lovelace')
            ->set('form.email', 'ada@example.com')
            ->set('form.password', 'Secret123!')
            ->set('form.password_confirmation', 'Other123!')
            ->call('register')
            ->assertHasErrors(['form.password' => 'La confirmation du mot de passe ne correspond pas.']);

        $this->assertDatabaseCount('users', 0);
    }

    public function test_first_and_last_name_cannot_exceed_255_characters(): void
    {
        Livewire::test(Register::class)
            ->set('form.first_name', str_repeat('a', 256))
            ->set('form.last_name', str_repeat('b', 256))
            ->set('form.email', 'ada@example.com')
            ->set('form.password', 'Secret123!')
            ->set('form.password_confirmation', 'Secret123!')
            ->call('register')
            ->assertHasErrors([
                'form.first_name' => 'max',
                'form.last_name' => 'max',
            ]);

        $this->assertDatabaseCount('users', 0);
    }
}
