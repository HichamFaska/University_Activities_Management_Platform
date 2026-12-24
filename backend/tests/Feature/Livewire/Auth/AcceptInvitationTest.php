<?php

namespace Tests\Feature\Livewire\Auth;

use App\Livewire\Auth\AcceptInvitation;
use App\Models\User;
use App\Models\UserInvitation;
use App\Services\UserInvitationService;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Livewire\Livewire;
use Tests\Feature\Auth\AuthTestCase;

class AcceptInvitationTest extends AuthTestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        Mail::fake();
    }

    public function test_the_invitation_page_renders_for_a_valid_token(): void
    {
        $user = User::factory()->unverified()->create(['email' => 'grace@example.com']);
        $token = app(UserInvitationService::class)->invite($user);

        $this->get(route('invitation.accept', $token))
            ->assertOk()
            ->assertSee('Activer votre compte')
            ->assertSee('grace@example.com');
    }

    public function test_an_invalid_token_shows_an_error_state(): void
    {
        $this->get(route('invitation.accept', 'invalid-token'))
            ->assertOk()
            ->assertSee('Lien invalide ou expiré');
    }

    public function test_an_expired_token_shows_an_error_state(): void
    {
        $user = User::factory()->unverified()->create();
        $token = 'expired-token';

        UserInvitation::create([
            'user_id' => $user->id,
            'token' => hash('sha256', $token),
            'expires_at' => now()->subMinute(),
        ]);

        $this->get(route('invitation.accept', $token))
            ->assertOk()
            ->assertSee('Lien invalide ou expiré');
    }

    public function test_accepting_an_invitation_sets_the_password_and_verifies_the_account(): void
    {
        $user = User::factory()->unverified()->create();
        $token = app(UserInvitationService::class)->invite($user);

        Livewire::test(AcceptInvitation::class, ['token' => $token])
            ->set('form.password', 'Secret123!')
            ->set('form.password_confirmation', 'Secret123!')
            ->call('accept')
            ->assertHasNoErrors()
            ->assertDispatched('toast-show')
            ->assertRedirect(route('login'));

        $user->refresh();

        $this->assertTrue(Hash::check('Secret123!', $user->password));
        $this->assertNotNull($user->email_verified_at);
        $this->assertNotNull(UserInvitation::firstOrFail()->used_at);
        $this->assertGuest();
    }

    public function test_a_used_token_can_no_longer_be_reused(): void
    {
        $user = User::factory()->unverified()->create();
        $token = app(UserInvitationService::class)->invite($user);

        Livewire::test(AcceptInvitation::class, ['token' => $token])
            ->set('form.password', 'Secret123!')
            ->set('form.password_confirmation', 'Secret123!')
            ->call('accept');

        Livewire::test(AcceptInvitation::class, ['token' => $token])
            ->assertSet('invalid', true)
            ->assertSee('Lien invalide ou expiré');
    }

    public function test_a_weak_password_is_rejected(): void
    {
        $user = User::factory()->unverified()->create();
        $token = app(UserInvitationService::class)->invite($user);

        Livewire::test(AcceptInvitation::class, ['token' => $token])
            ->set('form.password', 'weak')
            ->set('form.password_confirmation', 'weak')
            ->call('accept')
            ->assertHasErrors(['form.password']);

        $this->assertNull($user->fresh()->email_verified_at);
        $this->assertNull(UserInvitation::firstOrFail()->used_at);
    }
}
