<?php

namespace Tests\Feature\Livewire\Clubs;

use App\Livewire\Clubs\DeleteClub;
use App\Livewire\Clubs\IndexClub;
use App\Models\Club;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class IndexClubTest extends TestCase
{
    use LazilyRefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
    }

    public function test_guests_are_redirected_to_login(): void
    {
        $this->get(route('clubs.index'))->assertRedirect(route('login'));
    }

    public function test_authenticated_users_can_see_the_clubs_page(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get(route('clubs.index'))
            ->assertOk()
            ->assertSee('Clubs');
    }

    public function test_clubs_are_displayed_with_their_information(): void
    {
        $user = User::factory()->create();

        $club = Club::create([
            'name' => 'Football Club',
            'acronym' => 'FC',
            'founded_at' => '2018-09-01',
        ]);

        $member = User::factory()->create();

        $club->users()->attach($member, [
            'join_at' => now(),
            'status' => 'active',
        ]);

        Livewire::actingAs($user)
            ->test(IndexClub::class)
            ->assertSee('Football Club')
            ->assertSee('FC')
            ->assertSee('football-club')
            ->assertSee('01/09/2018')
            ->assertSee('1');
    }

    public function test_clubs_can_be_searched(): void
    {
        $user = User::factory()->create();

        Club::create(['name' => 'Football Club']);
        Club::create(['name' => 'Basketball Club']);

        Livewire::actingAs($user)
            ->test(IndexClub::class)
            ->set('search', 'Football')
            ->assertSee('Football Club')
            ->assertDontSee('Basketball Club');
    }

    public function test_the_search_can_be_reset(): void
    {
        $user = User::factory()->create();

        Club::create(['name' => 'Football Club']);
        Club::create(['name' => 'Basketball Club']);

        Livewire::actingAs($user)
            ->test(IndexClub::class)
            ->set('search', 'Football')
            ->assertDontSee('Basketball Club')
            ->call('resetFilters')
            ->assertSet('search', '')
            ->assertSee('Football Club')
            ->assertSee('Basketball Club');
    }

    public function test_clubs_are_paginated_ten_per_page(): void
    {
        $user = User::factory()->create();

        foreach (range(1, 12) as $index) {
            Club::create(['name' => 'Club '.$index]);
        }

        Livewire::actingAs($user)
            ->test(IndexClub::class)
            ->assertViewHas('clubs', function ($clubs): bool {
                return $clubs->count() === 10
                    && $clubs->total() === 12;
            });
    }

    public function test_the_list_refreshes_when_a_club_is_updated(): void
    {
        $user = User::factory()->create();

        Livewire::actingAs($user)
            ->test(IndexClub::class)
            ->dispatch('club-updated')
            ->assertOk();
    }

    public function test_a_club_can_be_deleted_from_the_list(): void
    {
        $user = User::factory()->create();

        $club = Club::create(['name' => 'Football Club']);

        Livewire::actingAs($user)
            ->test(DeleteClub::class, ['club' => $club])
            ->call('delete')
            ->assertDispatched('club-updated');

        $this->assertSoftDeleted('clubs', ['id' => $club->id]);
    }
}
