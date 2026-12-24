<?php

namespace App\Services;

use App\Events\UserInvited;
use App\Models\User;
use App\Models\UserInvitation;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class UserInvitationService {

    public function invite(User $user, int $expiresInHours = 48): string {
        $token = Str::random(64);
        $expiresAt = now()->addHours($expiresInHours);

        DB::transaction(function () use ($user, $token, $expiresAt) {
            $user->invitations()
                ->whereNull('used_at')
                ->delete();

            $user->invitations()->create([
                'token' => $this->hashToken($token),
                'expires_at' => $expiresAt,
            ]);
        });

        event(new UserInvited($user, $token));

        return $token;
    }

    public function findValid(string $token): ?UserInvitation {
        return UserInvitation::query()
            ->with('user')
            ->where('token', $this->hashToken($token))
            ->whereNull('used_at')
            ->where('expires_at', '>', now())
            ->first();
    }

    public function accept(string $token, string $password): ?User {
        
        return DB::transaction(function () use ($token, $password) {
            $invitation = UserInvitation::query()
                ->where('token', $this->hashToken($token))
                ->whereNull('used_at')
                ->where('expires_at', '>', now())
                ->lockForUpdate()
                ->first();

            if (! $invitation) {
                return null;
            }

            $user = $invitation->user;

            $user->password = Hash::make($password);
            $user->email_verified_at = now();
            $user->save();

            $invitation->update([
                'used_at' => now(),
            ]);

            return $user;
        });
    }

    public function revoke(UserInvitation $invitation): void {
        if (! $invitation->isUsed()) {
            $invitation->update(['used_at' => now()]);
        }
    }

    public function revokeAllFor(User $user): void {
        $user->invitations()
            ->whereNull('used_at')
            ->update(['used_at' => now()]);
    }

    private function hashToken(string $token): string {
        return hash('sha256', $token);
    }
}
