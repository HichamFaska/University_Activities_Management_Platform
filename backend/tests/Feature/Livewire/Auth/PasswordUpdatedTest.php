<?php

namespace Tests\Feature\Livewire\Auth;

use Tests\Feature\Auth\AuthTestCase;

class PasswordUpdatedTest extends AuthTestCase
{
    public function test_password_updated_page_renders_for_guests(): void
    {
        $this->get(route('password.updated'))
            ->assertOk()
            ->assertSee('Votre mot de passe a été modifié avec succès.');
    }

    public function test_password_updated_page_redirects_authenticated_users_to_dashboard(): void
    {
        $this->actingAs($this->createUser())
            ->get(route('password.updated'))
            ->assertRedirect(route('dashboard'));
    }
}
