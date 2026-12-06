<?php

namespace App\Livewire\Auth;

use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('components.layouts.guest', ['title' => 'Mot de passe modifié'])]
class PasswordUpdated extends Component {
    
    public function render() {
        return view('livewire.auth.password-updated');
    }
}
