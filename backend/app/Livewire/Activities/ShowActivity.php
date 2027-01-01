<?php

namespace App\Livewire\Activities;

use App\Models\Activity;
use App\Models\ActivityReport;
use App\Models\Reservation;
use App\Livewire\Forms\ValidationDecisionForm;
use App\Services\ActivityReportService;
use App\Services\ActivityService;
use App\Services\ReservationService;
use Flux\Flux;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Gate;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('components.layouts.app', ['title' => 'Détails de l\'activité'])]
class ShowActivity extends Component {

    public Activity $activity;

    public ValidationDecisionForm $decisionForm;

    public string $activeTab = 'presentation';

    public ValidationDecisionForm $reservationDecisionForm;

    public ValidationDecisionForm $reportDecisionForm;

    public string $reportContent = '';

    public function mount(Activity $activity): void {
        $this->authorize('view', $activity);

        $this->activity = $activity->load(['user', 'clubs', 'report.author', 'report.validator']);
        $this->reportContent = $this->activity->report?->content ?? '';

        if (auth()->user()->can('viewValidationHistory', $activity)) {
            $this->activity->load('validations.validator');
        }
    }

    public function updatedActiveTab(string $tab): void {
        if ($tab === 'history') {
            $this->authorize('viewValidationHistory', $this->activity);
        }
    }

    public function submit(ActivityService $activityService): void {
        $this->authorize('submit', $this->activity);

        $this->activity = $activityService->submit($this->activity);

        Flux::toast(
            heading: 'Activité soumise',
            text: 'L\'activité a été soumise pour validation.',
            variant: 'success'
        );

        $this->dispatch('activity-updated');
    }

    public function resubmit(ActivityService $activityService): void {
        $this->authorize('resubmit', $this->activity);

        $this->activity = $activityService->resubmit($this->activity);

        Flux::toast(
            heading: 'Activité resoumise',
            text: 'L\'activité a été resoumise pour validation.',
            variant: 'success'
        );

        $this->dispatch('activity-updated');
    }

    public function approve(ActivityService $activityService): void {
        $this->authorize('approve', $this->activity);
        $validated = $this->decisionForm->validate();

        $this->activity = $activityService->approve(
            $this->activity,
            auth()->user(),
            $validated['comments'],
        );
        $this->decisionForm->reset();

        Flux::toast(
            heading: 'Activité approuvée',
            text: 'L’activité est maintenant publiée.',
            variant: 'success'
        );

        $this->dispatch('activity-updated');
    }

    public function reject(ActivityService $activityService): void {
        $this->authorize('reject', $this->activity);

        $validated = $this->decisionForm->validate();

        $this->activity = $activityService->reject(
            $this->activity,
            auth()->user(),
            $validated['comments'],
        );
        $this->decisionForm->reset();

        Flux::toast(
            heading: 'Activité rejetée',
            text: 'Le commentaire de décision a été enregistré.',
            variant: 'success'
        );

        $this->dispatch('activity-updated');
    }

    public function approveReservation(int $reservationId, ReservationService $reservationService): void {

        $reservation = $this->activity->reservations()
            ->with('activity')
            ->findOrFail($reservationId);

        $this->authorize('approve', $reservation);

        $validated = $this->reservationDecisionForm->validate();

        $reservationService->approve(
            $reservation, auth()->user(),
            $validated['comments']
        );

        $this->reservationDecisionForm->reset();

        Flux::toast(
            heading: 'Réservation approuvée',
            text: 'La salle est réservée pour cette activité.',
            variant: 'success'
        );

        $this->dispatch('reservation-updated');
    }

    public function rejectReservation(int $reservationId, ReservationService $reservationService): void {

        $reservation = $this->activity->reservations()
            ->with('activity')
            ->findOrFail($reservationId);

        $this->authorize('reject', $reservation);

        $validated = $this->reservationDecisionForm->validate();

        $reservationService->reject(
            $reservation, auth()->user(),
            $validated['comments']
        );
        
        $this->reservationDecisionForm->reset();

        Flux::toast(
            heading: 'Réservation rejetée',
            text: 'Le commentaire de décision a été enregistré.',
            variant: 'success'
        );

        $this->dispatch('reservation-updated');
    }

    public function saveReport(ActivityReportService $reportService): void {
        $report = $this->activity->report;

        if ($report) {
            $this->authorize('update', $report);
        } else {
            $this->authorize('create', [ActivityReport::class, $this->activity]);
        }

        $validated = $this->validate([
            'reportContent' => ['required', 'string', 'max:5000'],
        ]);

        $reportService->save($this->activity, auth()->user(), $validated['reportContent']);

        $this->activity->load(['report.author', 'report.validator']);

        Flux::toast(
            heading: 'Bilan enregistré',
            text: 'Le bilan de l\'activité a été soumis pour validation.',
            variant: 'success'
        );

        $this->dispatch('activity-updated');
    }

    public function approveReport(ActivityReportService $reportService): void {
        $report = $this->activity->report;
        abort_if(! $report, 404);

        $this->authorize('approve', $report);

        $validated = $this->reportDecisionForm->validate();

        $reportService->approve($report, auth()->user(), $validated['comments']);
        $this->activity->load(['report.author', 'report.validator']);
        $this->reportDecisionForm->reset();

        Flux::toast(
            heading: 'Bilan approuvé',
            text: 'Le bilan de l\'activité a été validé.',
            variant: 'success'
        );

        $this->dispatch('activity-updated');
    }

    public function rejectReport(ActivityReportService $reportService): void {
        $report = $this->activity->report;
        abort_if(! $report, 404);

        $this->authorize('reject', $report);

        $validated = $this->reportDecisionForm->validate();

        $reportService->reject($report, auth()->user(), $validated['comments']);
        $this->activity->load(['report.author', 'report.validator']);
        $this->reportDecisionForm->reset();

        Flux::toast(
            heading: 'Bilan rejeté',
            text: 'Le bilan de l\'activité a été rejeté.',
            variant: 'success'
        );

        $this->dispatch('activity-updated');
    }

    public function archive(ActivityService $activityService): void {
        if (Gate::denies('archive', $this->activity)) {
            Flux::toast(
                heading: 'Action impossible',
                text: 'Seule une activité validée, terminée et dont le bilan est approuvé peut être archivée.',
                variant: 'danger'
            );

            return;
        }

        $this->activity = $activityService->archive($this->activity);

        Flux::toast(
            heading: 'Activité archivée',
            text: 'L\'activité a été archivée.',
            variant: 'success'
        );

        $this->dispatch('activity-updated');
    }

    public function render(): View {
        return view('livewire.activities.show-activity', [
            'reservations' => $this->activity->reservations()
                ->with(['salle', 'requester', 'decider', 'activity'])
                ->orderByDesc('created_at')
                ->get()
                ->filter(fn ($reservation) => auth()->user()->can('view', $reservation)),
        ]);
    }
}
