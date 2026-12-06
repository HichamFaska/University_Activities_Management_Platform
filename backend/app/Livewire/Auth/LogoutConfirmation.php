<?php

namespace App\Livewire\Auth;

use App\Services\AuthService;
use Livewire\Component;

class LogoutConfirmation extends Component {

    public function logout(AuthService $authService): void {
        $authService->logout();

        session()->flash('success', 'Vous avez été déconnecté avec succès.');
        $this->redirectRoute('login', navigate: true);
    }

    public function render() {
        return view('livewire.auth.logout-confirmation');
    }
}
