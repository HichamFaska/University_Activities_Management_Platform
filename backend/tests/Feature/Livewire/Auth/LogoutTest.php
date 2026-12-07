<?php

namespace Tests\Feature\Livewire\Auth;

use Tests\Feature\Auth\AuthTestCase;

class LogoutTest extends AuthTestCase
{
    public function test_logout_url_returns_not_found_for_guests(): void
    {
        $this->get('/logout')->assertNotFound();
    }

    public function test_logout_url_returns_not_found_for_authenticated_users(): void
    {
        $this->actingAs($this->createUser())
            ->get('/logout')
            ->assertNotFound();
    }
}
