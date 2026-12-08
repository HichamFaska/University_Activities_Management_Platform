<?php

namespace Tests\Feature\Livewire\Auth;

use App\Livewire\Auth\NewPassword;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Livewire\Livewire;
use Tests\Feature\Auth\AuthTestCase;

class NewPasswordTest extends AuthTestCase
{
    public function test_new_password_page_renders_for_guests_with_an_email(): void
    {
        $this->get(route('password.reset', ['token' => 'a-token', 'email' => 'jane@example.com']))
            ->assertOk()
            ->assertSee('Créer un nouveau mot de passe');
    }

    public function test_new_password_page_renders_for_guests_without_an_email(): void
    {
        $this->get(route('password.reset', ['token' => 'a-token']))
            ->assertOk();
    }

    public function test_new_password_page_redirects_authenticated_users_to_dashboard(): void
    {
        $this->actingAs($this->createUser())
            ->get(route('password.reset', ['token' => 'a-token', 'email' => 'jane@example.com']))
            ->assertRedirect(route('dashboard'));
    }

    public function test_valid_token_resets_the_password_and_redirects_to_confirmation(): void
    {
        $user = $this->createUser(['email' => 'jane@example.com']);
        $token = Password::createToken($user);

        Livewire::withQueryParams(['email' => 'jane@example.com'])
            ->test(NewPassword::class, ['token' => $token])
            ->set('form.password', 'NewSecret123!')
            ->set('form.password_confirmation', 'NewSecret123!')
            ->call('resetPassword')
            ->assertHasNoErrors()
            ->assertRedirect(route('password.updated'));

        $this->assertTrue(Hash::check('NewSecret123!', $user->fresh()->password));
        $this->assertDatabaseMissing('password_reset_tokens', ['email' => 'jane@example.com']);
    }

    public function test_invalid_token_does_not_change_the_password_and_redirects_to_request(): void
    {
        $user = $this->createUser(['email' => 'jane@example.com']);
        $originalPassword = $user->password;

        Livewire::withQueryParams(['email' => 'jane@example.com'])
            ->test(NewPassword::class, ['token' => 'invalid-token'])
            ->set('form.password', 'NewSecret123!')
            ->set('form.password_confirmation', 'NewSecret123!')
            ->call('resetPassword')
            ->assertDispatched('toast-show', fn (string $name, array $params): bool => $params['slots']['text'] === 'Impossible de réinitialiser le mot de passe. Vérifiez l’adresse e-mail ou demandez un nouveau lien.' && $params['dataset']['variant'] === 'danger')
            ->assertRedirect(route('password.request'));

        $this->assertSame($originalPassword, $user->fresh()->password);
    }

    public function test_expired_token_does_not_change_the_password_and_redirects_to_request(): void
    {
        $user = $this->createUser(['email' => 'jane@example.com']);
        $token = Password::createToken($user);
        $originalPassword = $user->password;

        $this->travel(61)->minutes();

        Livewire::withQueryParams(['email' => 'jane@example.com'])
            ->test(NewPassword::class, ['token' => $token])
            ->set('form.password', 'NewSecret123!')
            ->set('form.password_confirmation', 'NewSecret123!')
            ->call('resetPassword')
            ->assertDispatched('toast-show')
            ->assertRedirect(route('password.request'));

        $this->assertSame($originalPassword, $user->fresh()->password);
    }

    public function test_token_cannot_be_reused_after_a_successful_reset(): void
    {
        $user = $this->createUser(['email' => 'jane@example.com']);
        $token = Password::createToken($user);

        Livewire::withQueryParams(['email' => 'jane@example.com'])
            ->test(NewPassword::class, ['token' => $token])
            ->set('form.password', 'NewSecret123!')
            ->set('form.password_confirmation', 'NewSecret123!')
            ->call('resetPassword')
            ->assertRedirect(route('password.updated'));

        Livewire::withQueryParams(['email' => 'jane@example.com'])
            ->test(NewPassword::class, ['token' => $token])
            ->set('form.password', 'AnotherSecret123!')
            ->set('form.password_confirmation', 'AnotherSecret123!')
            ->call('resetPassword')
            ->assertDispatched('toast-show')
            ->assertRedirect(route('password.request'));

        $this->assertTrue(Hash::check('NewSecret123!', $user->fresh()->password));
    }

    public function test_token_from_another_account_cannot_reset_the_password(): void
    {
        $tokenOwner = $this->createUser(['email' => 'owner@example.com']);
        $otherUser = $this->createUser(['email' => 'other@example.com']);
        $token = Password::createToken($tokenOwner);

        Livewire::withQueryParams(['email' => 'other@example.com'])
            ->test(NewPassword::class, ['token' => $token])
            ->set('form.password', 'NewSecret123!')
            ->set('form.password_confirmation', 'NewSecret123!')
            ->call('resetPassword')
            ->assertDispatched('toast-show')
            ->assertRedirect(route('password.request'));

        $this->assertTrue(Hash::check('password', $tokenOwner->fresh()->password));
        $this->assertTrue(Hash::check('password', $otherUser->fresh()->password));
    }

    public function test_unknown_email_does_not_reset_a_password(): void
    {
        Livewire::withQueryParams(['email' => 'nobody@example.com'])
            ->test(NewPassword::class, ['token' => 'a-token'])
            ->set('form.password', 'NewSecret123!')
            ->set('form.password_confirmation', 'NewSecret123!')
            ->call('resetPassword')
            ->assertDispatched('toast-show')
            ->assertRedirect(route('password.request'));

        $this->assertDatabaseCount('password_reset_tokens', 0);
    }

    public function test_empty_payload_fails_validation(): void
    {
        Livewire::test(NewPassword::class, ['token' => 'a-token'])
            ->call('resetPassword')
            ->assertHasErrors([
                'form.email' => 'required',
                'form.password' => 'required',
            ]);
    }

    public function test_invalid_email_fails_validation(): void
    {
        Livewire::withQueryParams(['email' => 'not-an-email'])
            ->test(NewPassword::class, ['token' => 'a-token'])
            ->set('form.password', 'NewSecret123!')
            ->set('form.password_confirmation', 'NewSecret123!')
            ->call('resetPassword')
            ->assertHasErrors(['form.email' => 'email']);
    }

    public function test_weak_password_fails_validation(): void
    {
        Livewire::withQueryParams(['email' => 'jane@example.com'])
            ->test(NewPassword::class, ['token' => 'a-token'])
            ->set('form.password', 'short')
            ->set('form.password_confirmation', 'short')
            ->call('resetPassword')
            ->assertHasErrors(['form.password' => 'Le mot de passe doit contenir au moins 8 caractères.']);
    }

    public function test_mismatched_password_confirmation_fails_validation(): void
    {
        Livewire::withQueryParams(['email' => 'jane@example.com'])
            ->test(NewPassword::class, ['token' => 'a-token'])
            ->set('form.password', 'NewSecret123!')
            ->set('form.password_confirmation', 'OtherSecret123!')
            ->call('resetPassword')
            ->assertHasErrors(['form.password' => 'La confirmation du mot de passe ne correspond pas.']);
    }
}
