<?php

namespace App\Livewire\Calendar;

use App\Models\Activity;
use App\Services\ActivityService;
use Carbon\CarbonImmutable;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Url;
use Livewire\Component;
use Throwable;

#[Layout('components.layouts.app', ['title' => 'Calendrier'])]
class IndexCalendar extends Component {

    #[Url(as: 'mois')]
    public string $month = '';

    public bool $showPending = false;

    public ?string $selectedDate = null;

    public function mount(): void {
        $this->authorize('viewAny', Activity::class);

        $this->selectedDate = now()->toDateString();
    }

    public function previousMonth(): void {
        $this->month = $this->currentMonth()->subMonth()->format('Y-m');
    }

    public function nextMonth(): void {
        $this->month = $this->currentMonth()->addMonth()->format('Y-m');
    }

    public function today(): void {
        $this->month = now()->format('Y-m');
        $this->selectedDate = now()->toDateString();
    }

    public function selectDate(string $date): void {
        $this->selectedDate = $date;
    }

    public function render(ActivityService $activityService): View {
        $month = $this->currentMonth();
        $gridStart = $month->startOfWeek(CarbonImmutable::MONDAY);
        $gridEnd = $month->endOfMonth()->endOfWeek(CarbonImmutable::SUNDAY);

        $activities = $activityService->forCalendar($gridStart, $gridEnd, $this->showPending);

        $days = collect();

        for ($day = $gridStart; $day->lte($gridEnd); $day = $day->addDay()) {
            $days->push([
                'date' => $day,
                'in_month' => $day->format('Y-m') === $month->format('Y-m'),
                'is_today' => $day->isToday(),
                'activities' => $activities
                    ->filter(fn (Activity $activity) => $this->occursOn($activity, $day))
                    ->values(),
            ]);
        }

        return view('livewire.calendar.index-calendar', [
            'month' => $month,
            'weeks' => $days->chunk(7),
            'selectedDay' => $days->first(
                fn (array $day) => $day['date']->toDateString() === $this->selectedDate
            ),
        ]);
    }

    private function currentMonth(): CarbonImmutable {
        try {
            return CarbonImmutable::createFromFormat('!Y-m', $this->month)->startOfMonth();
        } catch (Throwable) {
            return CarbonImmutable::now()->startOfMonth();
        }
    }

    private function occursOn(Activity $activity, CarbonImmutable $day): bool {
        $start = $activity->start_at->copy()->startOfDay();
        $end = ($activity->end_at ?? $activity->start_at)->copy()->startOfDay();

        return $day->betweenIncluded($start, $end);
    }
}