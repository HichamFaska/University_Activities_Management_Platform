<?php

namespace Tests\Feature\Livewire\Auth;

use App\Livewire\Auth\LogoutConfirmation;
use Livewire\Livewire;
use Tests\Feature\Auth\AuthTestCase;

class LogoutConfirmationTest extends AuthTestCase
{
    public function test_confirmed_logout_logs_the_user_out_and_redirects_to_login(): void
    {
        $user = $this->createUser();

        $this->actingAs($user);

        Livewire::test(LogoutConfirmation::class)
            ->call('logout')
            ->assertDispatched('toast-show', fn (string $name, array $params): bool => $params['slots']['text'] === 'Vous avez été déconnecté avec succès.' && $params['dataset']['variant'] === 'success')
            ->assertRedirect(route('login'));

        $this->assertGuest();
    }
}
