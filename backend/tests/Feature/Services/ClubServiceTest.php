<?php

namespace Tests\Feature\Services;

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

    public function test_clubs_can_be_filtered_by_search(): void
    {
        $this->makeClub(['name' => 'Football Club']);
        $this->makeClub(['name' => 'Basketball Club']);

        $clubs = $this->clubService->paginate(['search' => 'Football']);

        $this->assertSame(1, $clubs->total());
        $this->assertSame('Football Club', $clubs->first()->name);
    }

    public function test_the_number_of_clubs_per_page_can_be_configured(): void
    {
        $this->makeClub(['name' => 'Football Club']);
        $this->makeClub(['name' => 'Basketball Club']);
        $this->makeClub(['name' => 'Robotics Club']);

        $this->assertSame(2, $this->clubService->paginate([], 2)->count());
    }

    public function test_a_club_can_be_created(): void
    {
        $parrain = User::factory()->create();

        $club = $this->clubService->create([
            'name' => 'Football Club',
            'acronym' => 'FC',
            'parrain_id' => $parrain->id,
        ]);

        $this->assertDatabaseHas('clubs', [
            'id' => $club->id,
            'name' => 'Football Club',
            'slug' => 'football-club',
            'parrain_id' => $parrain->id,
        ]);
    }

    public function test_a_club_can_be_updated(): void
    {
        $club = $this->makeClub(['name' => 'Football Club']);

        $updated = $this->clubService->update($club, ['name' => 'Basketball Club']);

        $this->assertSame('Basketball Club', $updated->name);
        $this->assertSame('basketball-club', $updated->slug);
    }

    public function test_deleting_a_club_deletes_it_permanently(): void
    {
        $club = $this->makeClub(['name' => 'Football Club']);

        $this->assertTrue($this->clubService->delete($club));
        $this->assertDatabaseMissing('clubs', ['id' => $club->id]);
    }

    public function test_deleting_a_club_removes_its_files(): void
    {
        Storage::fake('public');

        Storage::disk('public')->put('clubs/logos/logo.png', 'logo');
        Storage::disk('public')->put('clubs/covers/cover.png', 'cover');

        $club = $this->makeClub([
            'name' => 'Football Club',
            'logo_path' => 'clubs/logos/logo.png',
            'cover_image_path' => 'clubs/covers/cover.png',
        ]);

        $this->assertTrue($this->clubService->delete($club));

        $this->assertDatabaseMissing('clubs', ['id' => $club->id]);
        Storage::disk('public')->assertMissing('clubs/logos/logo.png');
        Storage::disk('public')->assertMissing('clubs/covers/cover.png');
    }

    public function test_deleting_a_club_without_files_does_not_fail(): void
    {
        $club = $this->makeClub(['name' => 'Football Club']);

        $this->assertTrue($this->clubService->delete($club));
        $this->assertDatabaseMissing('clubs', ['id' => $club->id]);
    }
}
