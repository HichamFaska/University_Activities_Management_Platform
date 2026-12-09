<?php

namespace App\Livewire;

use Flux\Flux;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('components.layouts.app', ['title' => 'Tableau de bord'])]
class Dashboard extends Component {

    public function mount(): void {
        if (session()->has('verified')) {
            Flux::toast(
                text: session('verified'),
                variant: 'success',
            );
        }
    }

    public function render() {
        return view('livewire.dashboard');
    }
}
