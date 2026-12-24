<?php

namespace App\Livewire\Users;

use App\Models\User;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('components.layouts.app', ['title' => 'Détails de l’utilisateur'])]
class ShowUser extends Component {

    public User $user;

    public function mount(User $user): void {
        $this->authorize('view', $user);

        $this->user = $user->load(['role', 'student.filiere']);
    }

    public function render() {
        return view('livewire.users.show-user');
    }
}
