<?php

namespace App\Livewire\Activities;

use App\Models\Activity;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('components.layouts.app', ['title' => 'Validations'])]
class IndexValidation extends Component {
    
    public function mount(): void {
        $this->authorize('', Activity::class);
    }

    public function render(): View {
        return view('livewire.activities.index-validation');
    }
}
