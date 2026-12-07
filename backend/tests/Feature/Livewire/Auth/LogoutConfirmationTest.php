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
            ->assertSessionHas('success', 'Vous avez été déconnecté avec succès.')
            ->assertRedirect(route('login'));

        $this->assertGuest();
    }
}
