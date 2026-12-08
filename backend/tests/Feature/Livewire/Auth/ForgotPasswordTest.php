<?php

namespace Tests\Feature\Livewire\Auth;

use App\Livewire\Auth\ForgotPassword;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Support\Facades\Notification;
use Livewire\Livewire;
use Tests\Feature\Auth\AuthTestCase;

class ForgotPasswordTest extends AuthTestCase
{
    public function test_forgot_password_page_renders_for_guests(): void
    {
        $this->get(route('password.request'))
            ->assertOk()
            ->assertSee('Mot de passe oublié ?');
    }

    public function test_forgot_password_page_redirects_authenticated_users_to_dashboard(): void
    {
        $this->actingAs($this->createUser())
            ->get(route('password.request'))
            ->assertRedirect(route('dashboard'));
    }

    public function test_known_email_sends_a_reset_link_and_stores_a_token(): void
    {
        Notification::fake();

        $user = $this->createUser(['email' => 'jane@example.com']);

        Livewire::test(ForgotPassword::class)
            ->set('form.email', 'jane@example.com')
            ->call('sendResetLink')
            ->assertDispatched('toast-show', fn (string $name, array $params): bool => $params['slots']['text'] === 'Si cette adresse e-mail est associée à un compte, un lien de réinitialisation vient de lui être envoyé.' && $params['dataset']['variant'] === 'success')
            ->assertRedirect(route('password.request'));

        Notification::assertSentTo($user, ResetPassword::class);
        $this->assertDatabaseHas('password_reset_tokens', ['email' => 'jane@example.com']);
    }

    public function test_unknown_email_reports_an_error_without_sending_a_notification(): void
    {
        Notification::fake();

        Livewire::test(ForgotPassword::class)
            ->set('form.email', 'nobody@example.com')
            ->call('sendResetLink')
            ->assertDispatched('toast-show', fn (string $name, array $params): bool => $params['slots']['text'] === 'Impossible d’envoyer un lien. Vérifiez l’adresse e-mail ou réessayez plus tard.' && $params['dataset']['variant'] === 'danger')
            ->assertRedirect(route('password.request'));

        Notification::assertNothingSent();
        $this->assertDatabaseCount('password_reset_tokens', 0);
    }

    public function test_empty_email_fails_validation_without_sending_a_notification(): void
    {
        Notification::fake();

        Livewire::test(ForgotPassword::class)
            ->call('sendResetLink')
            ->assertHasErrors(['form.email' => 'required']);

        Notification::assertNothingSent();
        $this->assertDatabaseCount('password_reset_tokens', 0);
    }

    public function test_invalid_email_fails_validation_without_sending_a_notification(): void
    {
        Notification::fake();

        Livewire::test(ForgotPassword::class)
            ->set('form.email', 'not-an-email')
            ->call('sendResetLink')
            ->assertHasErrors(['form.email' => 'email']);

        Notification::assertNothingSent();
        $this->assertDatabaseCount('password_reset_tokens', 0);
    }

    public function test_second_request_within_the_throttle_window_is_rejected(): void
    {
        Notification::fake();

        $user = $this->createUser(['email' => 'jane@example.com']);

        Livewire::test(ForgotPassword::class)
            ->set('form.email', 'jane@example.com')
            ->call('sendResetLink')
            ->assertDispatched('toast-show');

        Livewire::test(ForgotPassword::class)
            ->set('form.email', 'jane@example.com')
            ->call('sendResetLink')
            ->assertDispatched('toast-show')
            ->assertRedirect(route('password.request'));

        Notification::assertSentToTimes($user, ResetPassword::class, 1);
        $this->assertDatabaseCount('password_reset_tokens', 1);
    }

    public function test_new_request_is_allowed_once_the_throttle_window_has_passed(): void
    {
        Notification::fake();

        $user = $this->createUser(['email' => 'jane@example.com']);

        Livewire::test(ForgotPassword::class)
            ->set('form.email', 'jane@example.com')
            ->call('sendResetLink')
            ->assertDispatched('toast-show');

        $this->travel(61)->seconds();

        Livewire::test(ForgotPassword::class)
            ->set('form.email', 'jane@example.com')
            ->call('sendResetLink')
            ->assertDispatched('toast-show')
            ->assertRedirect(route('password.request'));

        Notification::assertSentToTimes($user, ResetPassword::class, 2);
    }
}
