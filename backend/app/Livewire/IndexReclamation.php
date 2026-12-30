<?php

namespace App\Livewire\Reclamations;

use App\Enums\ReclamationStatus;
use App\Models\Reclamation;
use Flux\Flux;
use Illuminate\Contracts\View\View;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('components.layouts.app', ['title' => 'Réclamations'])]
class IndexReclamation extends Component {

    use WithPagination;

    public string $search = '';
    public string $statusFilter = '';
    public int $perPage = 10;

    // Création / modification
    public ?int $editingId = null;
    public string $sujet = '';
    public string $message = '';

    // Détail
    public ?Reclamation $selectedReclamation = null;

    // Traitement (changement de statut)
    public ?int $processingId = null;
    public string $newStatus = '';

    // Suppression
    public ?int $deletingId = null;

    public function mount(): void {
        $this->authorize('viewAny', Reclamation::class);
    }

    public function updatedSearch(): void {
        $this->resetPage();
    }

    public function updatedStatusFilter(): void {
        $this->resetPage();
    }

    public function resetFilters(): void {
        $this->reset('search', 'statusFilter');
        $this->resetPage();
    }

    public function openCreateModal(): void {
        $this->authorize('create', Reclamation::class);

        $this->editingId = null;
        $this->reset('sujet', 'message');
        $this->resetValidation();

        Flux::modal('reclamation-form')->show();
    }

    public function openEditModal(int $id): void {
        $reclamation = Reclamation::findOrFail($id);
        $this->authorize('update', $reclamation);

        $this->editingId = $reclamation->id;
        $this->sujet = $reclamation->sujet;
        $this->message = $reclamation->message;
        $this->resetValidation();

        Flux::modal('reclamation-form')->show();
    }

    public function save(): void {
        $validated = $this->validate([
            'sujet' => ['required', 'string', 'min:3', 'max:255'],
            'message' => ['required', 'string', 'min:10', 'max:5000'],
        ], [
            'sujet.required' => 'Le sujet est obligatoire.',
            'sujet.min' => 'Le sujet doit contenir au moins 3 caractères.',
            'sujet.max' => 'Le sujet ne doit pas dépasser 255 caractères.',
            'message.required' => 'Le message est obligatoire.',
            'message.min' => 'Le message doit contenir au moins 10 caractères.',
            'message.max' => 'Le message ne doit pas dépasser 5000 caractères.',
        ]);

        if ($this->editingId) {
            $reclamation = Reclamation::findOrFail($this->editingId);
            $this->authorize('update', $reclamation);

            $reclamation->update([
                'sujet' => $validated['sujet'],
                'message' => $validated['message'],
            ]);

            Flux::toast(
                heading: 'Réclamation modifiée',
                text: 'Votre réclamation a été mise à jour avec succès.',
                variant: 'success',
            );
        } else {
            $this->authorize('create', Reclamation::class);

            Reclamation::create([
                'user_id' => auth()->id(),
                'sujet' => $validated['sujet'],
                'message' => $validated['message'],
            ]);

            Flux::toast(
                heading: 'Réclamation envoyée',
                text: 'Votre réclamation a bien été enregistrée et est en attente de traitement.',
                variant: 'success',
            );
        }

        $this->reset('editingId', 'sujet', 'message');
        $this->resetValidation();
        Flux::modal('reclamation-form')->close();
    }

    public function openShowModal(int $id): void {
        $reclamation = Reclamation::with('user')->findOrFail($id);
        $this->authorize('view', $reclamation);

        $this->selectedReclamation = $reclamation;
        Flux::modal('reclamation-show')->show();
    }

    public function openProcessModal(int $id): void {
        $reclamation = Reclamation::findOrFail($id);
        $this->authorize('process', $reclamation);

        $this->processingId = $reclamation->id;
        $this->newStatus = $reclamation->statut->value;
        $this->resetValidation();

        Flux::modal('reclamation-process')->show();
    }

    public function processReclamation(): void {
        $reclamation = Reclamation::findOrFail($this->processingId);
        $this->authorize('process', $reclamation);

        $validated = $this->validate([
            'newStatus' => ['required', Rule::enum(ReclamationStatus::class)],
        ]);

        $status = ReclamationStatus::from($validated['newStatus']);
        $reclamation->statut = $status;
        $reclamation->save();

        $this->reset('processingId', 'newStatus');
        $this->resetValidation();
        Flux::modal('reclamation-process')->close();

        Flux::toast(
            heading: 'Statut mis à jour',
            text: 'La réclamation est désormais marquée « '.$status->label().' ».',
            variant: 'success',
        );
    }

    public function openDeleteModal(int $id): void {
        $reclamation = Reclamation::findOrFail($id);
        $this->authorize('delete', $reclamation);

        $this->deletingId = $reclamation->id;
        Flux::modal('reclamation-delete')->show();
    }

    public function deleteReclamation(): void {
        $reclamation = Reclamation::findOrFail($this->deletingId);
        $this->authorize('delete', $reclamation);

        $reclamation->delete();

        $this->reset('deletingId');
        Flux::modal('reclamation-delete')->close();

        Flux::toast(
            heading: 'Réclamation supprimée',
            text: 'La réclamation a été supprimée avec succès.',
            variant: 'success',
        );
    }

    public function render(): View {
        $user = auth()->user();
        $canViewAll = $user->can('reclamations.view_all');

        $query = Reclamation::query()
            ->with('user')
            ->when(! $canViewAll, fn ($q) => $q->where('user_id', $user->id))
            ->when($this->statusFilter !== '', fn ($q) => $q->where('statut', $this->statusFilter))
            ->when(trim($this->search) !== '', function ($q) use ($canViewAll) {
                $term = '%'.trim($this->search).'%';
                $q->where(function ($sub) use ($term, $canViewAll) {
                    $sub->where('sujet', 'like', $term)
                        ->orWhere('message', 'like', $term);

                    if ($canViewAll) {
                        $sub->orWhereHas('user', function ($userQuery) use ($term) {
                            $userQuery->where('first_name', 'like', $term)
                                ->orWhere('last_name', 'like', $term)
                                ->orWhere('email', 'like', $term);
                        });
                    }
                });
            })
            ->latest();

        return view('livewire.reclamations.index-reclamation', [
            'reclamations' => $query->paginate($this->perPage),
            'statuses' => ReclamationStatus::cases(),
            'canViewAll' => $canViewAll,
        ]);
    }
}
