<?php

namespace App\Livewire\Activities;

use App\Models\Activity;
use App\Services\ActivityRegistrationService;
use Flux\Flux;
use Illuminate\Contracts\View\View;
use Livewire\Component;

class ActivityRegistration extends Component {

    public Activity $activity;

    public function mount(Activity $activity): void {
        $this->activity = $activity;
    }

    public function register(ActivityRegistrationService $registrationService): void {
        $this->authorize('participate', $this->activity);

        $user = auth()->user();

        if ($registrationService->isRegistered($this->activity, $user)) {
            Flux::toast(
                heading: 'Inscription impossible',
                text: 'Vous êtes déjà inscrit à cette activité.',
                variant: 'danger'
            );
            return;
        }

        if (! $this->activity->isRegistrationOpen()) {
            Flux::toast(
                heading: 'Inscription impossible',
                text: 'Les inscriptions à cette activité ne sont pas ouvertes.',
                variant: 'danger'
            );
            return;
        }

        $success = $registrationService->register($this->activity, $user);

        if (! $success) {
            Flux::toast(
                heading: 'Inscription impossible',
                text: 'L\'activité est complète : aucune place n\'est disponible.',
                variant: 'danger'
            );
            return;
        }

        Flux::toast(
            heading: 'Inscription réussie',
            text: 'Vous êtes maintenant inscrit à cette activité.',
            variant: 'success'
        );
    }

    public function unregister(ActivityRegistrationService $registrationService): void {
        $this->authorize('participate', $this->activity);

        $success = $registrationService->unregister($this->activity, auth()->user());

        if (! $success) {
            Flux::toast(
                heading: 'Erreur',
                text: 'Vous n\'êtes pas inscrit à cette activité.',
                variant: 'danger'
            );
            return;
        }

        Flux::toast(
            heading: 'Désinscription',
            text: 'Vous avez été désinscrit de cette activité.',
            variant: 'success'
        );
    }

    public function render(ActivityRegistrationService $registrationService): View {
        $isRegistered = $registrationService->isRegistered($this->activity, auth()->user());

        return view('livewire.activities.activity-registration', [
            'isRegistered' => $isRegistered,
        ]);
    }
}
