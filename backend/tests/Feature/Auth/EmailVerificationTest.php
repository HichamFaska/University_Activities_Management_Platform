<?php

namespace Tests\Feature\Auth;

use App\Livewire\Auth\VerifyEmail as VerifyEmailPage;
use Illuminate\Auth\Notifications\VerifyEmail;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\URL;
use Livewire\Livewire;

class EmailVerificationTest extends AuthTestCase
{
    public function test_unverified_user_is_redirected_to_the_verification_notice(): void
    {
        $user = $this->createUser(['email_verified_at' => null]);

        $this->actingAs($user)
            ->get(route('dashboard'))
            ->assertRedirect(route('verification.notice'));
    }

    public function test_email_can_be_verified_with_a_signed_link(): void
    {
        $user = $this->createUser(['email_verified_at' => null]);

        $url = URL::temporarySignedRoute(
            'verification.verify',
            now()->addMinutes(60),
            ['id' => $user->id, 'hash' => sha1($user->email)],
        );

        $this->actingAs($user)
            ->get($url)
            ->assertRedirect(route('dashboard'));

        $this->assertTrue($user->fresh()->hasVerifiedEmail());
    }

    public function test_verifying_the_email_flashes_a_success_message(): void
    {
        $user = $this->createUser(['email_verified_at' => null]);

        $url = URL::temporarySignedRoute(
            'verification.verify',
            now()->addMinutes(60),
            ['id' => $user->id, 'hash' => sha1($user->email)],
        );

        $this->actingAs($user)
            ->get($url)
            ->assertRedirect(route('dashboard'))
            ->assertSessionHas('verified', 'Votre adresse e-mail a bien été vérifiée.');
    }

    public function test_dashboard_dispatches_a_toast_after_email_verification(): void
    {
        $user = $this->createUser();

        $this->withSession(['verified' => 'Votre adresse e-mail a bien été vérifiée.']);

        Livewire::actingAs($user)
            ->test(\App\Livewire\Dashboard::class)
            ->assertDispatched('toast-show');
    }

    public function test_verified_user_is_redirected_away_from_the_notice_page(): void
    {
        $user = $this->createUser();

        $this->actingAs($user)
            ->get(route('verification.notice'))
            ->assertRedirect(route('dashboard'));
    }

    public function test_verification_notice_page_renders_for_unverified_users(): void
    {
        $user = $this->createUser(['email_verified_at' => null]);

        $this->actingAs($user)
            ->get(route('verification.notice'))
            ->assertOk()
            ->assertSee('Renvoyer le lien de vérification')
            ->assertSee('toast-show', false);
    }

    public function test_resend_from_the_verification_page_sends_a_notification(): void
    {
        Notification::fake();

        $user = $this->createUser(['email_verified_at' => null]);

        Livewire::actingAs($user)
            ->test(VerifyEmailPage::class)
            ->call('resend')
            ->assertDispatched('toast-show');

        Notification::assertSentTo($user, VerifyEmail::class);
    }

    public function test_resend_is_limited_to_three_requests_per_minute(): void
    {
        Notification::fake();

        $user = $this->createUser(['email_verified_at' => null]);

        $component = Livewire::actingAs($user)->test(VerifyEmailPage::class);

        for ($i = 0; $i < 3; $i++) {
            $component->call('resend');
        }

        Notification::assertSentToTimes($user, VerifyEmail::class, 3);

        // La 4e demande est refusée : aucune notification supplémentaire.
        $component->call('resend')->assertDispatched('toast-show');

        Notification::assertSentToTimes($user, VerifyEmail::class, 3);
    }

    public function test_verified_user_cannot_request_a_new_link(): void
    {
        Notification::fake();

        $user = $this->createUser();

        $this->actingAs($user)
            ->get(route('verification.notice'))
            ->assertRedirect(route('dashboard'));

        Notification::assertNothingSent();
    }

    public function test_verification_link_can_be_resent(): void
    {
        Notification::fake();

        $user = $this->createUser(['email_verified_at' => null]);

        $this->actingAs($user)
            ->post(route('verification.send'))
            ->assertSessionHas('status', 'verification-link-sent');

        Notification::assertSentTo($user, VerifyEmail::class);
    }
}
