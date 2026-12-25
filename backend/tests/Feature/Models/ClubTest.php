<?php

namespace Tests\Feature\Models;

use App\Models\Club;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ClubTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_a_slug_is_generated_from_the_name_on_creation(): void
    {
        $club = $this->makeClub(['name' => 'Football Club']);

        $this->assertSame('football-club', $club->slug);
    }

    public function test_the_slug_is_regenerated_when_the_name_changes(): void
    {
        $club = $this->makeClub(['name' => 'Football Club']);

        $club->update(['name' => 'Basketball Club']);

        $this->assertSame('basketball-club', $club->slug);
    }

    public function test_the_slug_is_kept_when_other_fields_change(): void
    {
        $club = $this->makeClub(['name' => 'Football Club']);

        $club->update(['acronym' => 'FC']);

        $this->assertSame('football-club', $club->slug);
    }

    public function test_a_club_uses_its_slug_as_the_route_key(): void
    {
        $club = $this->makeClub(['name' => 'Football Club']);

        $this->assertSame('slug', $club->getRouteKeyName());
        $this->assertSame('football-club', $club->getRouteKey());
    }

    public function test_social_links_and_founded_at_are_cast(): void
    {
        $club = $this->makeClub([
            'name' => 'Football Club',
            'social_links' => ['facebook' => 'https://facebook.com/fc'],
            'founded_at' => '2018-09-01',
        ]);

        $this->assertIsArray($club->social_links);
        $this->assertSame('https://facebook.com/fc', $club->social_links['facebook']);
        $this->assertSame('2018-09-01', $club->founded_at->format('Y-m-d'));
    }

    public function test_logo_and_cover_urls_are_null_without_files(): void
    {
        $club = $this->makeClub(['name' => 'Football Club']);

        $this->assertNull($club->logo_url);
        $this->assertNull($club->cover_image_url);
    }

    public function test_logo_and_cover_urls_are_generated_from_the_stored_paths(): void
    {
        Storage::fake('public');

        Storage::disk('public')->put('clubs/logos/logo.png', 'logo');
        Storage::disk('public')->put('clubs/covers/cover.png', 'cover');

        $club = $this->makeClub([
            'name' => 'Football Club',
            'logo_path' => 'clubs/logos/logo.png',
            'cover_image_path' => 'clubs/covers/cover.png',
        ]);

        $this->assertStringContainsString('clubs/logos/logo.png', $club->logo_url);
        $this->assertStringContainsString('clubs/covers/cover.png', $club->cover_image_url);
    }

    public function test_a_club_can_be_deleted(): void
    {
        $club = $this->makeClub(['name' => 'Football Club']);

        $club->delete();

        $this->assertDatabaseMissing('clubs', ['id' => $club->id]);
        $this->assertNull(Club::find($club->id));
    }

    public function test_clubs_can_be_searched_by_name_acronym_slug_or_description(): void
    {
        $this->makeClub(['name' => 'Football Club', 'acronym' => 'FC']);
        $this->makeClub(['name' => 'Basketball Club', 'acronym' => 'BC']);
        $this->makeClub([
            'name' => 'Robotics Club',
            'description' => 'Atelier de robotique et de football robotique',
        ]);

        $this->assertSame(1, Club::search('Football Club')->count());
        $this->assertSame(1, Club::search('BC')->count());
        $this->assertSame(1, Club::search('basketball-club')->count());
        $this->assertSame(1, Club::search('robotique')->count());
    }

    public function test_a_club_requires_a_parrain(): void
    {
        $this->expectException(\Illuminate\Database\QueryException::class);

        Club::create(['name' => 'Football Club']);
    }

    public function test_an_empty_search_returns_every_club(): void
    {
        $this->makeClub(['name' => 'Football Club']);
        $this->makeClub(['name' => 'Basketball Club']);

        $this->assertSame(2, Club::search(null)->count());
        $this->assertSame(2, Club::search('   ')->count());
    }
}
