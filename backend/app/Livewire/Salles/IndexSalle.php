<?php

namespace App\Livewire\Salles;

use App\Enums\SalleType;
use App\Models\Salle;
use App\Services\SalleService;
use Flux\Flux;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Layout;
use Livewire\Attributes\On;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('components.layouts.app', ['title' => 'Salles'])]
class IndexSalle extends Component {

    use WithPagination;

    public string $search = '';
    public string $type = '';
    public string $isAvailable = '';
    public int $perPage = 10;

    public function mount(): void {
        $this->authorize('viewAny', Salle::class);
    }

    #[On('salle-created')]
    #[On('salle-updated')]
    #[On('salle-deleted')]
    public function refreshSalles(): void {}

    public function updated(string $property): void {
        if (in_array($property, ['search', 'type', 'isAvailable', 'perPage'], true)) {
            $this->resetPage();
        }
    }

    public function resetFilters(): void {
        $this->reset(['search', 'type', 'isAvailable']);
        $this->resetPage();
    }

    public function toggleAvailability(Salle $salle, SalleService $salleService): void {
        $this->authorize('update', $salle);

        $salle = $salleService->toggleAvailability($salle);

        Flux::toast(
            heading: $salle->isAvailable() ? 'Salle disponible' : 'Salle indisponible',
            text: "La salle {$salle->name} est maintenant "
                .($salle->isAvailable() ? 'disponible.' : 'marquée indisponible.'),
            variant: 'success'
        );
    }

    public function render(SalleService $salleService): View {
        return view('livewire.salles.index-salle', [
            'salles' => $salleService->paginate([
                'search' => $this->search,
                'type' => $this->type,
                'is_available' => match ($this->isAvailable) {
                    '1' => true,
                    '0' => false,
                    default => null,
                },
            ], $this->perPage),
            'types' => SalleType::cases(),
        ]);
    }
}
