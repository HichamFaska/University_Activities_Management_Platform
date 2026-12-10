<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;

class ProfileService {

    public function __construct(
        private readonly FileStorageService $fileStorage
    ) {}

    public function update(User $user, array $data): User {
        $user->update($data);

        return $user->refresh();
    }

    public function updateEmail(User $user, string $email): User {
        if ($email === $user->email) {
            return $user;
        }

        $user->update(['email' => $email]);

        $user->forceFill(['email_verified_at' => null])->save();

        $user->sendEmailVerificationNotification();

        return $user->refresh();
    }

    public function updatePassword(User $user, string $password): void {
        $user->update([
            'password' => Hash::make($password),
        ]);
    }

    public function updateAvatar(User $user, UploadedFile $file): User {
        $newPath = $this->fileStorage->replace($file, $user->avatar, 'avatars');

        $user->update([
            'avatar' => $newPath,
        ]);

        return $user->refresh();
    }

    public function deleteAvatar(User $user): User {
        $this->fileStorage->delete($user->avatar);

        $user->update([
            'avatar' => null,
        ]);

        return $user->refresh();
    }

    public function deleteAccount(User $user): void {
        $avatar = $user->avatar;

        $user->delete();

        $this->fileStorage->delete($avatar);
    }

    public function requestPasswordReset(string $email): string {
        return Password::sendResetLink([
            'email' => $email,
        ]);
    }

    public function resetPassword(array $credentials): string {
        return Password::reset(
            $credentials,
            function (User $user, string $password) {
                $user->forceFill([
                    'password' => Hash::make($password),
                ])->save();
            }
        );
    }
}
