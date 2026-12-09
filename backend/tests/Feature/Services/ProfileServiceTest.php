<?php

namespace Tests\Feature\Services;

use App\Services\ProfileService;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Auth\Notifications\VerifyEmail;
use Illuminate\Filesystem\FilesystemAdapter;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\Storage;
use Tests\Feature\Auth\AuthTestCase;

class ProfileServiceTest extends AuthTestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('public');
    }

    public function test_update_updates_the_profile_fields(): void
    {
        $user = $this->createUser();

        $updated = app(ProfileService::class)->update($user, [
            'first_name' => 'Ada',
            'last_name' => 'Lovelace',
            'email' => 'ada@example.com',
            'phone' => '+33123456789',
        ]);

        $this->assertSame('Ada', $updated->first_name);
        $this->assertSame('Lovelace', $updated->last_name);
        $this->assertSame('ada@example.com', $updated->email);
        $this->assertSame('+33123456789', $updated->phone);
        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'first_name' => 'Ada',
            'email' => 'ada@example.com',
        ]);
    }

    public function test_update_with_a_new_email_resets_verification_and_resends_the_link(): void
    {
        Notification::fake();

        $user = $this->createUser(['email' => 'old@example.com']);

        $updated = app(ProfileService::class)->update($user, [
            'first_name' => $user->first_name,
            'last_name' => $user->last_name,
            'email' => 'new@example.com',
            'phone' => $user->phone,
        ]);

        $this->assertSame('new@example.com', $updated->email);
        $this->assertNull($updated->email_verified_at);
        Notification::assertSentTo($updated, VerifyEmail::class);
    }

    public function test_update_without_email_change_does_not_send_a_verification_email(): void
    {
        Notification::fake();

        $user = $this->createUser(['email' => 'same@example.com']);

        $updated = app(ProfileService::class)->update($user, [
            'first_name' => 'Ada',
            'last_name' => $user->last_name,
            'email' => 'same@example.com',
            'phone' => $user->phone,
        ]);

        Notification::assertNothingSent();
        $this->assertNotNull($updated->email_verified_at);
    }

    public function test_update_password_with_the_correct_current_password_hashes_the_new_password(): void
    {
        $user = $this->createUser();

        app(ProfileService::class)->updatePassword($user, 'NewPassword123!');

        $this->assertTrue(Hash::check('NewPassword123!', $user->fresh()->password));
        $this->assertFalse(Hash::check('password', $user->fresh()->password));
    }

    public function test_update_avatar_stores_the_file_and_returns_the_refreshed_user(): void
    {
        $user = $this->createUser();

        $updated = app(ProfileService::class)
            ->updateAvatar($user, UploadedFile::fake()->image('avatar.jpg'));

        $this->assertStringStartsWith('avatars/', $updated->avatar);
        $this->publicDisk()->assertExists($updated->avatar);
        $this->assertSame($updated->avatar, $user->fresh()->avatar);
    }

    public function test_update_avatar_deletes_the_previous_avatar(): void
    {
        $user = $this->createUser();
        $service = app(ProfileService::class);

        $previousAvatar = $service->updateAvatar($user, UploadedFile::fake()->image('old.jpg'))->avatar;
        $newAvatar = $service->updateAvatar($user->fresh(), UploadedFile::fake()->image('new.jpg'))->avatar;

        $this->publicDisk()->assertMissing($previousAvatar);
        $this->publicDisk()->assertExists($newAvatar);
        $this->assertSame($newAvatar, $user->fresh()->avatar);
    }

    public function test_delete_avatar_deletes_the_file_and_clears_the_column(): void
    {
        $user = $this->createUser();
        $service = app(ProfileService::class);

        $user = $service->updateAvatar($user, UploadedFile::fake()->image('avatar.jpg'));
        $avatar = $user->avatar;

        $updated = $service->deleteAvatar($user);

        $this->publicDisk()->assertMissing($avatar);
        $this->assertNull($updated->avatar);
        $this->assertNull($user->fresh()->avatar);
    }

    public function test_delete_avatar_is_safe_when_the_user_has_no_avatar(): void
    {
        $user = $this->createUser();

        $updated = app(ProfileService::class)->deleteAvatar($user);

        $this->assertNull($updated->avatar);
    }

    public function test_delete_account_soft_deletes_the_user_and_removes_the_avatar(): void
    {
        $user = $this->createUser();
        $service = app(ProfileService::class);

        $user = $service->updateAvatar($user, UploadedFile::fake()->image('avatar.jpg'));
        $avatar = $user->avatar;

        $service->deleteAccount($user);

        $this->assertSoftDeleted($user);
        $this->publicDisk()->assertMissing($avatar);
    }

    public function test_request_password_reset_sends_a_reset_link(): void
    {
        Notification::fake();

        $user = $this->createUser(['email' => 'jane@example.com']);

        $status = app(ProfileService::class)->requestPasswordReset('jane@example.com');

        $this->assertSame(Password::RESET_LINK_SENT, $status);
        Notification::assertSentTo($user, ResetPassword::class);
        $this->assertDatabaseHas('password_reset_tokens', ['email' => 'jane@example.com']);
    }

    public function test_request_password_reset_for_an_unknown_email_sends_nothing(): void
    {
        Notification::fake();

        $status = app(ProfileService::class)->requestPasswordReset('nobody@example.com');

        $this->assertSame(Password::INVALID_USER, $status);
        Notification::assertNothingSent();
        $this->assertDatabaseCount('password_reset_tokens', 0);
    }

    public function test_reset_password_with_a_valid_token_changes_the_password(): void
    {
        $user = $this->createUser(['email' => 'jane@example.com']);
        $token = Password::createToken($user);

        $status = app(ProfileService::class)->resetPassword([
            'email' => 'jane@example.com',
            'password' => 'NewPassword123!',
            'password_confirmation' => 'NewPassword123!',
            'token' => $token,
        ]);

        $this->assertSame(Password::PASSWORD_RESET, $status);
        $this->assertTrue(Hash::check('NewPassword123!', $user->fresh()->password));
        $this->assertDatabaseMissing('password_reset_tokens', ['email' => 'jane@example.com']);
    }

    public function test_reset_password_with_an_invalid_token_keeps_the_old_password(): void
    {
        $user = $this->createUser(['email' => 'jane@example.com']);

        $status = app(ProfileService::class)->resetPassword([
            'email' => 'jane@example.com',
            'password' => 'NewPassword123!',
            'password_confirmation' => 'NewPassword123!',
            'token' => 'invalid-token',
        ]);

        $this->assertSame(Password::INVALID_TOKEN, $status);
        $this->assertTrue(Hash::check('password', $user->fresh()->password));
    }

    private function publicDisk(): FilesystemAdapter
    {
        /** @var FilesystemAdapter $disk */
        $disk = Storage::disk('public');

        return $disk;
    }
}
