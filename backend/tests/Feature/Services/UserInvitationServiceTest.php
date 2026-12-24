<?php

namespace Tests\Feature\Services;

use App\Mail\UserInvitationMail;
use App\Models\User;
use App\Models\UserInvitation;
use App\Services\UserInvitationService;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class UserInvitationServiceTest extends TestCase
{
    use LazilyRefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Mail::fake();
    }

    public function test_invite_stores_a_hashed_token_with_an_expiration(): void
    {
        $user = User::factory()->create();

        $token = app(UserInvitationService::class)->invite($user, 24);

        $this->assertDatabaseHas('user_invitations', [
            'user_id' => $user->id,
            'token' => hash('sha256', $token),
            'used_at' => null,
        ]);

        $this->assertDatabaseMissing('user_invitations', [
            'token' => $token,
        ]);

        $invitation = UserInvitation::firstOrFail();

        $this->assertTrue($invitation->expires_at->isFuture());
        $this->assertTrue($invitation->isValid());

        Mail::assertQueued(UserInvitationMail::class, function (UserInvitationMail $mail) use ($user, $token): bool {
            return $mail->user->is($user)
                && $mail->token === $token
                && str_contains($mail->invitationUrl(), $token);
        });
    }

    public function test_find_valid_returns_the_invitation_for_a_valid_token(): void
    {
        $user = User::factory()->create();
        $service = app(UserInvitationService::class);

        $token = $service->invite($user);
        $invitation = $service->findValid($token);

        $this->assertNotNull($invitation);
        $this->assertTrue($invitation->user->is($user));
    }

    public function test_expired_invitations_are_not_valid(): void
    {
        $user = User::factory()->create();
        $token = 'plain-token';

        UserInvitation::create([
            'user_id' => $user->id,
            'token' => hash('sha256', $token),
            'expires_at' => now()->subMinute(),
        ]);

        $this->assertNull(app(UserInvitationService::class)->findValid($token));
    }

    public function test_accept_sets_the_password_verifies_the_email_and_consumes_the_token(): void
    {
        $user = User::factory()->unverified()->create();
        $service = app(UserInvitationService::class);
        $token = $service->invite($user);

        $accepted = $service->accept($token, 'Secret123!');

        $this->assertNotNull($accepted);
        $this->assertTrue(Hash::check('Secret123!', $user->fresh()->password));
        $this->assertNotNull($user->fresh()->email_verified_at);
        $this->assertNotNull(UserInvitation::firstOrFail()->used_at);
        $this->assertNull($service->findValid($token));
        $this->assertNull($service->accept($token, 'Another123!'));
    }

    public function test_a_new_invitation_revokes_the_previous_ones(): void
    {
        $user = User::factory()->create();
        $service = app(UserInvitationService::class);

        $oldToken = $service->invite($user);
        $newToken = $service->invite($user);

        $this->assertNull($service->findValid($oldToken));
        $this->assertNotNull($service->findValid($newToken));
        $this->assertDatabaseCount('user_invitations', 1);
    }

    public function test_revoke_invalidates_an_invitation(): void
    {
        $user = User::factory()->create();
        $service = app(UserInvitationService::class);
        $token = $service->invite($user);

        $invitation = $service->findValid($token);
        $service->revoke($invitation);

        $this->assertNull($service->findValid($token));
    }
}
