<?php

namespace Tests\Feature\Http\Middleware;

use Tests\Feature\Auth\AuthTestCase;

class EnsureUserIsActiveTest extends AuthTestCase
{
    public function test_guests_are_redirected_to_login(): void
    {
        $this->get(route('dashboard'))
            ->assertRedirect(route('login'));
    }

    public function test_active_users_can_access_the_dashboard(): void
    {
        $this->actingAs($this->createUser())
            ->get(route('dashboard'))
            ->assertOk();
    }

    public function test_inactive_users_are_logged_out_and_redirected_to_login(): void
    {
        $this->actingAs($this->createInactiveUser())
            ->get(route('dashboard'))
            ->assertSessionHas('error', 'Votre compte est désactivé. Contactez l’administration.')
            ->assertRedirect(route('login'));

        $this->assertGuest();
    }
}
