<?php

namespace App\Livewire\Auth;

use App\Models\User;
use Flux\Flux;
use Illuminate\Support\Facades\RateLimiter;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('components.layouts.guest', ['title' => 'Vérification de l’e-mail'])]
class VerifyEmail extends Component {

    public function mount(): void {
        // Un utilisateur déjà vérifié n'a rien à faire sur cette page.
        if (auth()->user()->hasVerifiedEmail()) {
            $this->redirectRoute('dashboard', navigate: true);
        }
    }

    public function resend(): void {
        /** @var User $user */
        $user = auth()->user();

        if ($user->hasVerifiedEmail()) {
            $this->redirectRoute('dashboard', navigate: true);

            return;
        }

        $key = 'verify-email:'.$user->id;

        if (RateLimiter::tooManyAttempts($key, 3)) {
            Flux::toast(
                heading: 'Trop de demandes',
                text: 'Trop de demandes. Réessayez dans '
                    .RateLimiter::availableIn($key)
                    .' secondes.',
                variant: 'warning',
            );

            return;
        }

        RateLimiter::hit($key, 60);

        $user->sendEmailVerificationNotification();

        Flux::toast(
            heading: 'E-mail envoyé',
            text: 'Un nouveau lien de vérification vient de vous être envoyé.',
            variant: 'success',
        );
    }

    public function render() {
        return view('livewire.auth.verify-email');
    }
}
