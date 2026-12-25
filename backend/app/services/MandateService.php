<?php

namespace App\Services;

use App\Models\Club;
use App\Models\Mandate;
use App\Models\Position;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class MandateService {

    public function isActiveMember(Club $club, User $user): bool {
        return User::query()
            ->activeMemberOf($club)
            ->whereKey($user->getKey())
            ->exists();
    }

    public function hasActiveMandate(User $user): bool {
        return Mandate::query()
            ->forUser($user)
            ->active(today())
            ->exists();
    }

    public function isPositionOccupied(Club $club, Position $position): bool {
        return Mandate::query()
            ->forClub($club)
            ->forPosition($position)
            ->active(today())
            ->exists();
    }

    /**
     * @throws ValidationException
     */
    public function create(Club $club, array $data): Mandate {
        
        return DB::transaction(function () use ($club, $data) {
            
            $user = User::query()
                ->lockForUpdate()
                ->findOrFail($data['user_id']);

            $position = Position::query()
                ->lockForUpdate()
                ->findOrFail($data['position_id']);

            if (! $this->isActiveMember($club, $user)) {
                throw ValidationException::withMessages([
                    'form.userId' => 'Le membre doit être un membre actif du club.',
                ]);
            }

            if ($this->hasActiveMandate($user)) {
                throw ValidationException::withMessages([
                    'form.userId' => 'Ce membre possède déjà un mandat actif.',
                ]);
            }

            if ($this->isPositionOccupied($club, $position)) {
                throw ValidationException::withMessages([
                    'form.positionId' => 'Ce poste est déjà occupé.',
                ]);
            }

            return Mandate::create([
                'user_id' => $user->id,
                'club_id' => $club->id,
                'position_id' => $position->id,
                'start_at' => $data['start_at'],
                'end_at' => $data['end_at'],
            ]);
        });
    }

    public function delete(Mandate $mandate): bool {
        return (bool) $mandate->delete();
    }
}
