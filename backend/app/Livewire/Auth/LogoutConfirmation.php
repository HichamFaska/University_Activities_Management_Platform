<?php

namespace App\Livewire\Auth;

use App\Services\AuthService;
use Flux\Flux;
use Livewire\Component;

class LogoutConfirmation extends Component {

    public function logout(AuthService $authService): void {
        $authService->logout();

        Flux::toast(text: 'Vous avez été déconnecté avec succès.', variant: 'success');
        $this->redirectRoute('login', navigate: true);
    }

    public function render() {
        return view('livewire.auth.logout-confirmation');
    }
}
