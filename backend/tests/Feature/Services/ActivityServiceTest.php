<?php

namespace Tests\Feature\Services;

use App\Enums\ActivityStatus;
use App\Models\Activity;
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

    public function test_an_activity_can_be_created_with_multiple_clubs(): void
    {
        $firstClub = $this->makeClub(['name' => 'Football Club']);
        $secondClub = $this->makeClub(['name' => 'Basketball Club']);

        $activity = $this->activityService->create([
            'title' => 'Tournoi multi-clubs',
            'start_at' => '2026-12-20 10:00:00',
            'status' => ActivityStatus::DRAFT->value,
        ], [$firstClub->id, $secondClub->id]);

        $this->assertCount(2, $activity->clubs);
        $this->assertTrue($activity->clubs->contains($firstClub));
        $this->assertTrue($activity->clubs->contains($secondClub));
    }

    public function test_paginate_mine_returns_all_statuses_of_the_user_only(): void
    {
        $owner = User::factory()->create();
        $other = User::factory()->create();
        $club = $this->makeClub(['name' => 'Football Club']);

        foreach (ActivityStatus::cases() as $status) {
            $this->activityService->create([
                'title' => "Mon activité {$status->value}",
                'start_at' => '2026-12-20 10:00:00',
                'status' => $status->value,
                'user_id' => $owner->id,
            ], [$club->id]);
        }

        $this->activityService->create([
            'title' => 'Activité d\'un autre',
            'start_at' => '2026-12-20 10:00:00',
            'status' => ActivityStatus::VALIDATED->value,
            'user_id' => $other->id,
        ], [$club->id]);

        $activities = $this->activityService->paginateMine($owner);

        $this->assertSame(count(ActivityStatus::cases()), $activities->total());
        $this->assertTrue($activities->getCollection()->every(fn (Activity $activity) => $activity->user_id === $owner->id));
        $this->assertSame(1, $this->activityService->paginateMine($owner, ['search' => 'draft'])->total());
        $this->assertSame(1, $this->activityService->paginateMine($owner, ['status' => ActivityStatus::REJECTED->value])->total());
    }

    public function test_paginate_only_returns_validated_activities(): void
    {
        $club = $this->makeClub(['name' => 'Football Club']);

        foreach (ActivityStatus::cases() as $status) {
            $this->activityService->create([
                'title' => "Activité {$status->value}",
                'start_at' => '2026-12-20 10:00:00',
                'status' => $status->value,
            ], [$club->id]);
        }

        $this->activityService->create([
            'title' => 'Tournoi de football',
            'start_at' => '2026-12-21 10:00:00',
            'status' => ActivityStatus::VALIDATED->value,
        ], [$club->id]);

        $activities = $this->activityService->paginate();

        $this->assertSame(2, $activities->total());
        $this->assertSame(
            ['Activité validated', 'Tournoi de football'],
            $activities->getCollection()->pluck('title')->sort()->values()->all()
        );
        $this->assertSame(1, $this->activityService->paginate(['search' => 'football'])->total());
        $this->assertSame(0, $this->activityService->paginate(['search' => 'draft'])->total());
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
        $club = $this->makeClub(['name' => 'Football Club']);

        $activity = $this->activityService->create([
            'title' => 'Tournoi',
            'start_at' => '2026-12-20 10:00:00',
            'status' => ActivityStatus::DRAFT->value,
        ], [$club->id]);

        $this->assertSame(ActivityStatus::PENDING, $this->activityService->submit($activity)->status);
        $this->assertSame(ActivityStatus::VALIDATED, $this->activityService->validate($activity)->status);
        $this->assertSame(ActivityStatus::ARCHIVED, $this->activityService->archive($activity)->status);
        $this->assertSame(ActivityStatus::REJECTED, $this->activityService->reject($activity)->status);
    }

    public function test_deleting_an_activity_soft_deletes_it(): void
    {
        $club = $this->makeClub(['name' => 'Football Club']);

        $activity = $this->activityService->create([
            'title' => 'Tournoi',
            'start_at' => '2026-12-20 10:00:00',
        ], [$club->id]);

        $this->assertTrue($this->activityService->delete($activity));
        $this->assertSoftDeleted('activities', ['id' => $activity->id]);
        $this->assertSame(0, Activity::query()->count());
    }
}
