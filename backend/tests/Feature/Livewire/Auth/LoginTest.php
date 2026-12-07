<?php

namespace Tests\Feature\Livewire\Auth;

use App\Livewire\Auth\Login;
use Livewire\Livewire;
use Tests\Feature\Auth\AuthTestCase;

class LoginTest extends AuthTestCase
{
    public function test_login_page_renders_for_guests(): void
    {
        $this->get(route('login'))
            ->assertOk()
            ->assertSee('Connectez-vous à votre compte');
    }

    public function test_login_page_redirects_authenticated_users_to_dashboard(): void
    {
        $this->actingAs($this->createUser())
            ->get(route('login'))
            ->assertRedirect(route('dashboard'));
    }

    public function test_valid_credentials_authenticate_the_user_and_redirect_to_dashboard(): void
    {
        $user = $this->createUser(['email' => 'jane@example.com']);

        Livewire::test(Login::class)
            ->set('form.email', 'jane@example.com')
            ->set('form.password', 'password')
            ->call('login')
            ->assertHasNoErrors()
            ->assertRedirect(route('dashboard'));

        $this->assertAuthenticatedAs($user);
    }

    public function test_login_redirects_to_the_intended_url(): void
    {
        $this->createUser(['email' => 'jane@example.com']);

        $this->withSession(['url.intended' => route('home')]);

        Livewire::test(Login::class)
            ->set('form.email', 'jane@example.com')
            ->set('form.password', 'password')
            ->call('login')
            ->assertRedirect(route('home'));
    }

    public function test_remember_me_persists_a_remember_token(): void
    {
        $user = $this->createUser([
            'email' => 'remember@example.com',
            'remember_token' => null,
        ]);

        Livewire::test(Login::class)
            ->set('form.email', 'remember@example.com')
            ->set('form.password', 'password')
            ->set('form.remember', true)
            ->call('login')
            ->assertRedirect(route('dashboard'));

        $this->assertAuthenticatedAs($user);
        $this->assertNotNull($user->fresh()->remember_token);
    }

    public function test_wrong_password_does_not_authenticate_and_dispatches_an_error_toast(): void
    {
        $this->createUser(['email' => 'jane@example.com']);

        Livewire::test(Login::class)
            ->set('form.email', 'jane@example.com')
            ->set('form.password', 'WrongPassword123!')
            ->call('login')
            ->assertNoRedirect()
            ->assertDispatched('toast-show');

        $this->assertGuest();
    }

    public function test_unknown_email_does_not_authenticate_and_dispatches_an_error_toast(): void
    {
        Livewire::test(Login::class)
            ->set('form.email', 'nobody@example.com')
            ->set('form.password', 'password')
            ->call('login')
            ->assertNoRedirect()
            ->assertDispatched('toast-show');

        $this->assertGuest();
    }

    public function test_inactive_account_does_not_authenticate_and_dispatches_an_error_toast(): void
    {
        $this->createInactiveUser(['email' => 'blocked@example.com']);

        Livewire::test(Login::class)
            ->set('form.email', 'blocked@example.com')
            ->set('form.password', 'password')
            ->call('login')
            ->assertNoRedirect()
            ->assertDispatched('toast-show');

        $this->assertGuest();
    }

    public function test_empty_credentials_surface_a_validation_toast(): void
    {
        Livewire::test(Login::class)
            ->call('login')
            ->assertDispatched('toast-show', fn (string $name, array $params): bool => $params['slots']['text'] === 'Le champ adresse e-mail est obligatoire.');

        $this->assertGuest();
    }

    public function test_invalid_email_surfaces_a_validation_toast(): void
    {
        Livewire::test(Login::class)
            ->set('form.email', 'not-an-email')
            ->set('form.password', 'password')
            ->call('login')
            ->assertDispatched('toast-show', fn (string $name, array $params): bool => $params['slots']['text'] === 'Veuillez saisir une adresse e-mail valide.');

        $this->assertGuest();
    }
}
