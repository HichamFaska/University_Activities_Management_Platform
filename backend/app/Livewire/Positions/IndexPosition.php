<?php

namespace App\Livewire\Positions;

use App\Models\Position;
use App\Services\PositionService;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Layout;
use Livewire\Attributes\On;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('components.layouts.app', ['title' => 'Postes'])]
class IndexPosition extends Component {

    use WithPagination;

    public function mount(): void {
        $this->authorize('viewAny', Position::class);
    }

    #[On('position-deleted')]
    public function refreshPositions(): void {}

    public function render(PositionService $positionService): View {
        return view('livewire.positions.index-position', [
            'positions' => $positionService->paginate(),
        ]);
    }
}
