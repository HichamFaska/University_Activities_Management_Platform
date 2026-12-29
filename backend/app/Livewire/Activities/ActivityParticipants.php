<?php

namespace App\Livewire\Activities;

use App\Models\Activity;
use App\Services\ActivityRegistrationService;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('components.layouts.app', ['title' => 'Participants de l\'activité'])]
class ActivityParticipants extends Component {

    use WithPagination;

    public Activity $activity;

    public function mount(Activity $activity): void {
        $this->activity = $activity;
    }

    public function render(ActivityRegistrationService $registrationService): View {
        $this->authorize('viewParticipants', $this->activity);

        $participants = $registrationService->getParticipants($this->activity, 10);

        return view('livewire.activities.activity-participants', [
            'participants' => $participants,
        ]);
    }
}
