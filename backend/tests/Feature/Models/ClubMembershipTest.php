<?php

namespace Tests\Feature\Models;

use App\Enums\MembershipStatus;
use App\Models\Club;
use App\Models\Mandate;
use App\Models\Membership;
use App\Models\Position;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class ClubMembershipTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_users_and_clubs_are_related_through_the_membership_pivot(): void
    {
        $user = User::factory()->create();

        $club = Club::create([
            'name' => 'Football Club',
            'slug' => 'football-club',
        ]);

        $club->users()->attach($user, [
            'join_at' => now(),
            'status' => 'active',
        ]);

        $this->assertTrue($user->clubs()->whereKey($club->id)->exists());
        $this->assertTrue($club->users()->whereKey($user->id)->exists());

        $membership = $user->clubs()->first()->pivot;

        $this->assertInstanceOf(Membership::class, $membership);
        $this->assertSame(MembershipStatus::ACTIVE, $membership->status);

        $this->assertDatabaseHas('memberships', [
            'user_id' => $user->id,
            'club_id' => $club->id,
            'status' => 'active',
        ]);
    }

    public function test_a_club_uses_its_slug_as_the_route_key(): void
    {
        $club = Club::create([
            'name' => 'Football Club',
            'slug' => 'football-club',
        ]);

        $this->assertSame('football-club', $club->getRouteKey());
    }

    public function test_memberships_and_positions_are_related_through_the_mandates_pivot(): void
    {
        $user = User::factory()->create();

        $club = Club::create([
            'name' => 'Football Club',
            'slug' => 'football-club',
        ]);

        $position = Position::create([
            'name' => 'President',
            'description' => 'Club president',
        ]);

        $club->users()->attach($user, [
            'join_at' => now(),
            'status' => 'active',
        ]);

        $membership = Membership::firstOrFail();

        $membership->positions()->attach($position, [
            'start_at' => now(),
            'end_at' => now()->addYear(),
        ]);

        $this->assertTrue($membership->positions()->whereKey($position->id)->exists());
        $this->assertTrue($position->memberships()->whereKey($membership->id)->exists());

        $pivot = $membership->positions()->first()->pivot;

        $this->assertInstanceOf(Mandate::class, $pivot);
        $this->assertNotNull($pivot->start_at);
        $this->assertNotNull($pivot->end_at);

        $this->assertDatabaseHas('mandates', [
            'membership_id' => $membership->id,
            'position_id' => $position->id,
        ]);
    }
}
