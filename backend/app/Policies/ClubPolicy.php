<?php

namespace App\Policies;

use App\Enums\MemberStatus;
use App\Models\Club;
use App\Models\User;
use App\Services\Authorization\PermissionService;

class ClubPolicy {

    public function __construct(
        private readonly PermissionService $permissionService
    ) {}

    public function viewAny(User $user): bool {
        return $user->can('clubs.view');
    }

    public function view(User $user, Club $club): bool {
        return $user->can('clubs.view');
    }

    public function create(User $user): bool {
        return $user->can('clubs.create');
    }

    public function update(User $user, Club $club): bool {
        return $this->permissionService->hasPermission($user, 'clubs.update', $club);
    }

    public function delete(User $user, Club $club): bool {
        return $this->permissionService->hasPermission($user, 'clubs.delete', $club);
    }

    public function viewMembers(User $user, Club $club): bool {
        return $this->permissionService->hasPermission($user, 'members.view', $club);
    }

    public function generateTrombinoscope(User $user, Club $club): bool {
        return $this->permissionService->hasPermission($user, 'members.generate_trombinoscope', $club);
    }

    public function addMember(User $user, Club $club): bool {
        return $this->permissionService->hasPermission($user, 'members.create', $club);
    }

    public function updateMember(User $user, Club $club): bool {
        return $this->permissionService->hasPermission($user, 'members.update', $club);
    }

    public function deleteMember(User $user, Club $club): bool {
        return $this->permissionService->hasPermission($user, 'members.delete', $club);
    }

    public function changeMemberStatus(User $user, Club $club, User $member): bool {
        return ! $user->is($member) && $this->updateMember($user, $club);
    }

    public function removeMember(User $user, Club $club, User $member): bool {
        return ! $user->is($member) && $this->deleteMember($user, $club);
    }

    public function requestMembership(User $user, Club $club): bool {
        if (! $user->can('memberships.request')) {
            return false;
        }

        return ! $user->hasMembershipStatusIn($club, [
            MemberStatus::ACTIVE->value,
            MemberStatus::PENDING->value,
        ]);
    }

    public function viewMembershipRequests(User $user, Club $club): bool {
        return $this->permissionService->hasPermission($user, 'memberships.view', $club);
    }

    public function approveMembership(User $user, Club $club): bool {
        return $this->permissionService->hasPermission($user, 'members.update', $club);
    }

    public function rejectMembership(User $user, Club $club): bool {
        return $this->permissionService->hasPermission($user, 'members.update', $club);
    }

    public function viewOffice(User $user, Club $club): bool {
        if ($this->permissionService->hasPermission($user, 'mandates.view', $club)) {
            return true;
        }

        return $club->parrain_id === $user->id;
    }

    public function viewMandateHistory(User $user, Club $club): bool {
        return $this->permissionService->hasPermission($user, 'mandates.view_history', $club);
    }

    public function createMandate(User $user, Club $club): bool {
        return $this->permissionService->hasPermission($user, 'mandates.create', $club);
    }

    public function updateMandate(User $user, Club $club): bool {
        return $this->permissionService->hasPermission($user, 'mandates.update', $club);
    }

    public function deleteMandate(User $user, Club $club): bool {
        return $this->permissionService->hasPermission($user, 'mandates.delete', $club);
    }
}
