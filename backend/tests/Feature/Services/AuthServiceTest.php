<?php

namespace Tests\Feature\Services;

use App\Services\AuthService;
use Illuminate\Auth\Notifications\VerifyEmail;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Illuminate\Validation\ValidationException;
use Tests\Feature\Auth\AuthTestCase;

class AuthServiceTest extends AuthTestCase
{
    public function test_register_creates_a_user_with_the_default_role_and_a_hashed_password(): void
    {
        $this->seedRoles();

        $user = app(AuthService::class)->register([
            'first_name' => 'Ada',
            'last_name' => 'Lovelace',
            'email' => 'ada@example.com',
            'password' => 'Secret123!',
        ]);

        $this->assertSame('Ada', $user->first_name);
        $this->assertSame('Lovelace', $user->last_name);
        $this->assertSame('ada@example.com', $user->email);
        $this->assertSame('Utilisateur', $user->role->name);
        $this->assertTrue($user->fresh()->is_active);
        $this->assertTrue(Hash::check('Secret123!', $user->password));
        $this->assertDatabaseHas('users', ['email' => 'ada@example.com']);
    }

    public function test_register_sends_a_verification_email(): void
    {
        Notification::fake();

        $this->seedRoles();

        $user = app(AuthService::class)->register([
            'first_name' => 'Ada',
            'last_name' => 'Lovelace',
            'email' => 'ada@example.com',
            'password' => 'Secret123!',
        ]);

        Notification::assertSentTo($user, VerifyEmail::class);
        $this->assertNull($user->fresh()->email_verified_at);
    }

    public function test_register_does_not_authenticate_the_user(): void
    {
        $this->seedRoles();

        app(AuthService::class)->register([
            'first_name' => 'Ada',
            'last_name' => 'Lovelace',
            'email' => 'ada@example.com',
            'password' => 'Secret123!',
        ]);

        $this->assertGuest();
    }

    public function test_login_authenticates_a_user_with_valid_credentials(): void
    {
        $user = $this->createUser(['email' => 'jane@example.com']);

        app(AuthService::class)->login('jane@example.com', 'password');

        $this->assertAuthenticatedAs($user);
    }

    public function test_login_with_remember_me_persists_a_remember_token(): void
    {
        $user = $this->createUser([
            'email' => 'jane@example.com',
            'remember_token' => null,
        ]);

        app(AuthService::class)->login('jane@example.com', 'password', true);

        $this->assertAuthenticatedAs($user);
        $this->assertNotNull($user->fresh()->remember_token);
    }

    public function test_login_with_wrong_password_throws_a_validation_exception_and_stays_guest(): void
    {
        $this->createUser(['email' => 'jane@example.com']);

        try {
            app(AuthService::class)->login('jane@example.com', 'WrongPassword123!');
            $this->fail('A ValidationException should have been thrown.');
        } catch (ValidationException $exception) {
            $this->assertSame(
                'Connexion impossible. Vérifiez vos identifiants ou contactez l’administration.',
                $exception->errors()['email'][0],
            );
        }

        $this->assertGuest();
    }

    public function test_login_with_unknown_email_throws_a_validation_exception_and_stays_guest(): void
    {
        try {
            app(AuthService::class)->login('nobody@example.com', 'Password123!');
            $this->fail('A ValidationException should have been thrown.');
        } catch (ValidationException $exception) {
            $this->assertSame(
                'Connexion impossible. Vérifiez vos identifiants ou contactez l’administration.',
                $exception->errors()['email'][0],
            );
        }

        $this->assertGuest();
    }

    public function test_login_with_an_inactive_account_logs_out_and_throws_a_validation_exception(): void
    {
        $this->createInactiveUser(['email' => 'blocked@example.com']);

        try {
            app(AuthService::class)->login('blocked@example.com', 'password');
            $this->fail('A ValidationException should have been thrown.');
        } catch (ValidationException $exception) {
            $this->assertStringContainsString(
                'Votre compte est désactivé.',
                $exception->errors()['email'][0],
            );
        }

        $this->assertGuest();
    }

    public function test_logout_logs_the_user_out(): void
    {
        $this->actingAs($this->createUser());

        app(AuthService::class)->logout();

        $this->assertGuest();
    }
}
