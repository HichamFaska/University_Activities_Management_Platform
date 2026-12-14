<?php

namespace Tests\Feature\Services;

use App\Models\Club;
use App\Models\User;
use App\Services\ClubService;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ClubServiceTest extends TestCase
{
    use LazilyRefreshDatabase;

    private ClubService $clubService;

    protected function setUp(): void
    {
        parent::setUp();

        $this->clubService = app(ClubService::class);
    }

    public function test_clubs_are_paginated_with_their_members_count(): void
    {
        $club = Club::create(['name' => 'Football Club']);
        $user = User::factory()->create();

        $club->users()->attach($user, [
            'join_at' => now(),
            'status' => 'active',
        ]);

        $clubs = $this->clubService->paginate();

        $this->assertSame(1, $clubs->total());
        $this->assertSame(1, $clubs->first()->users_count);
    }

    public function test_clubs_can_be_filtered_by_search(): void
    {
        Club::create(['name' => 'Football Club']);
        Club::create(['name' => 'Basketball Club']);

        $clubs = $this->clubService->paginate(['search' => 'Football']);

        $this->assertSame(1, $clubs->total());
        $this->assertSame('Football Club', $clubs->first()->name);
    }

    public function test_the_number_of_clubs_per_page_can_be_configured(): void
    {
        Club::create(['name' => 'Football Club']);
        Club::create(['name' => 'Basketball Club']);
        Club::create(['name' => 'Robotics Club']);

        $this->assertSame(2, $this->clubService->paginate([], 2)->count());
    }

    public function test_a_club_can_be_created(): void
    {
        $club = $this->clubService->create([
            'name' => 'Football Club',
            'acronym' => 'FC',
        ]);

        $this->assertDatabaseHas('clubs', [
            'id' => $club->id,
            'name' => 'Football Club',
            'slug' => 'football-club',
        ]);
    }

    public function test_a_club_can_be_updated(): void
    {
        $club = Club::create(['name' => 'Football Club']);

        $updated = $this->clubService->update($club, ['name' => 'Basketball Club']);

        $this->assertSame('Basketball Club', $updated->name);
        $this->assertSame('basketball-club', $updated->slug);
    }

    public function test_trashed_clubs_only_include_soft_deleted_clubs(): void
    {
        $active = Club::create(['name' => 'Football Club']);
        $trashed = Club::create(['name' => 'Basketball Club']);

        $this->clubService->delete($trashed);

        $trashedClubs = $this->clubService->trashed();

        $this->assertSame(1, $trashedClubs->total());
        $this->assertSame('Basketball Club', $trashedClubs->first()->name);
        $this->assertNotSame($active->id, $trashedClubs->first()->id);
    }

    public function test_deleting_a_club_soft_deletes_it(): void
    {
        $club = Club::create(['name' => 'Football Club']);

        $this->assertTrue($this->clubService->delete($club));
        $this->assertSoftDeleted('clubs', ['id' => $club->id]);
    }

    public function test_a_trashed_club_can_be_restored_by_slug(): void
    {
        $club = Club::create(['name' => 'Football Club']);
        $club->delete();

        $this->assertTrue($this->clubService->restore('football-club'));
        $this->assertNotSoftDeleted('clubs', ['id' => $club->id]);
    }

    public function test_restoring_an_unknown_slug_fails(): void
    {
        $this->expectException(\Illuminate\Database\Eloquent\ModelNotFoundException::class);

        $this->clubService->restore('unknown-club');
    }

    public function test_a_trashed_club_can_be_permanently_deleted(): void
    {
        Storage::fake('public');

        Storage::disk('public')->put('clubs/logos/logo.png', 'logo');
        Storage::disk('public')->put('clubs/covers/cover.png', 'cover');

        $club = Club::create([
            'name' => 'Football Club',
            'logo_path' => 'clubs/logos/logo.png',
            'cover_image_path' => 'clubs/covers/cover.png',
        ]);

        $club->delete();

        $this->assertTrue($this->clubService->forceDelete('football-club'));

        $this->assertDatabaseMissing('clubs', ['id' => $club->id]);
        Storage::disk('public')->assertMissing('clubs/logos/logo.png');
        Storage::disk('public')->assertMissing('clubs/covers/cover.png');
    }

    public function test_force_deleting_a_club_without_files_does_not_fail(): void
    {
        $club = Club::create(['name' => 'Football Club']);
        $club->delete();

        $this->assertTrue($this->clubService->forceDelete('football-club'));
        $this->assertDatabaseMissing('clubs', ['id' => $club->id]);
    }
}
