<?php

namespace App\Livewire\Filieres;

use App\Services\FiliereService;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Layout;
use Livewire\Attributes\On;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('components.layouts.app', ['title' => 'Filières'])]
class IndexFiliere extends Component {

    use WithPagination;

    public string $search = '';
    public int $perPage = 10;

    #[On('filiere-created')]
    #[On('filiere-updated')]
    public function refreshFilieres(): void {}

    #[On('filiere-deleted')]
    public function refreshAfterDelete(): void {
        $this->resetPage();
    }

    public function updatedSearch(): void {
        $this->resetPage();
    }

    public function resetFilters(): void {
        $this->reset('search');
        $this->resetPage();
    }

    public function render(FiliereService $filiereService): View {
        return view('livewire.filieres.index-filiere', [
            'filieres' => $filiereService->paginate([
                'search' => $this->search,
            ], $this->perPage),
        ]);
    }
}