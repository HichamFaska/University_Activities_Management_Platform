<?php

namespace Tests\Feature\Services;

use App\Enums\ActivityStatus;
use App\Models\Activity;
use App\Models\Club;
use App\Models\User;
use App\Services\ActivityService;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class ActivityServiceTest extends TestCase
{
    use LazilyRefreshDatabase;

    private ActivityService $activityService;

    protected function setUp(): void
    {
        parent::setUp();

        $this->activityService = app(ActivityService::class);
    }

    public function test_an_activity_can_be_created_with_clubs(): void
    {
        $user = User::factory()->create();
        $club = $this->makeClub(['name' => 'Football Club']);

        $activity = $this->activityService->create([
            'title' => 'Tournoi inter-clubs',
            'start_at' => '2026-12-20 10:00:00',
            'status' => ActivityStatus::DRAFT->value,
            'user_id' => $user->id,
        ], [$club->id]);

        $this->assertDatabaseHas('activities', [
            'id' => $activity->id,
            'title' => 'Tournoi inter-clubs',
            'slug' => 'tournoi-inter-clubs',
            'status' => 'draft',
            'user_id' => $user->id,
        ]);

        $this->assertTrue($activity->clubs->contains($club));
    }

    public function test_activities_can_be_filtered_by_search_and_status(): void
    {
        $this->activityService->create([
            'title' => 'Tournoi de football',
            'start_at' => '2026-12-20 10:00:00',
            'status' => ActivityStatus::PENDING->value,
        ]);

        $this->activityService->create([
            'title' => 'Soirée culturelle',
            'start_at' => '2026-12-21 18:00:00',
            'status' => ActivityStatus::VALIDATED->value,
        ]);

        $this->assertSame(1, $this->activityService->paginate(['search' => 'football'])->total());
        $this->assertSame(1, $this->activityService->paginate(['status' => 'validated'])->total());
        $this->assertSame(1, $this->activityService->paginate(['status' => ActivityStatus::PENDING->value])->total());
    }

    public function test_an_activity_can_be_updated_and_its_clubs_synced(): void
    {
        $firstClub = $this->makeClub(['name' => 'Football Club']);
        $secondClub = $this->makeClub(['name' => 'Basketball Club']);

        $activity = $this->activityService->create([
            'title' => 'Tournoi',
            'start_at' => '2026-12-20 10:00:00',
        ], [$firstClub->id]);

        $updated = $this->activityService->update($activity, [
            'title' => 'Grand tournoi',
        ], [$secondClub->id]);

        $this->assertSame('Grand tournoi', $updated->title);
        $this->assertSame('grand-tournoi', $updated->slug);
        $this->assertFalse($updated->clubs->contains($firstClub));
        $this->assertTrue($updated->clubs->contains($secondClub));
    }

    public function test_activity_status_can_follow_the_workflow(): void
    {
        $activity = $this->activityService->create([
            'title' => 'Tournoi',
            'start_at' => '2026-12-20 10:00:00',
            'status' => ActivityStatus::DRAFT->value,
        ]);

        $this->assertSame(ActivityStatus::PENDING, $this->activityService->submit($activity)->status);
        $this->assertSame(ActivityStatus::VALIDATED, $this->activityService->validate($activity)->status);
        $this->assertSame(ActivityStatus::ARCHIVED, $this->activityService->archive($activity)->status);
        $this->assertSame(ActivityStatus::REJECTED, $this->activityService->reject($activity)->status);
    }

    public function test_deleting_an_activity_soft_deletes_it(): void
    {
        $activity = $this->activityService->create([
            'title' => 'Tournoi',
            'start_at' => '2026-12-20 10:00:00',
        ]);

        $this->assertTrue($this->activityService->delete($activity));
        $this->assertSoftDeleted('activities', ['id' => $activity->id]);
        $this->assertSame(0, Activity::query()->count());
    }
}
