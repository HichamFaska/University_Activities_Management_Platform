<?php

namespace Tests\Feature\Livewire\Profile;

use App\Livewire\Profile\UpdatePassword;
use Illuminate\Support\Facades\Hash;
use Livewire\Livewire;
use Tests\Feature\Auth\AuthTestCase;

class UpdatePasswordTest extends AuthTestCase
{
    public function test_password_can_be_updated_with_the_current_password(): void
    {
        $user = $this->createUser();

        $this->actingAs($user);

        Livewire::test(UpdatePassword::class)
            ->set('form.current_password', 'password')
            ->set('form.password', 'NewPassword123!')
            ->set('form.password_confirmation', 'NewPassword123!')
            ->call('save')
            ->assertHasNoErrors()
            ->assertDispatched('toast-show', fn (string $name, array $params): bool => $params['slots']['text'] === 'Votre mot de passe a été mis à jour.' && $params['dataset']['variant'] === 'success')
            ->assertRedirect(route('profile'));

        $this->assertTrue(Hash::check('NewPassword123!', $user->fresh()->password));
    }

    public function test_password_is_not_updated_with_an_incorrect_current_password(): void
    {
        $user = $this->createUser();

        $this->actingAs($user);

        Livewire::test(UpdatePassword::class)
            ->set('form.current_password', 'WrongPassword123!')
            ->set('form.password', 'NewPassword123!')
            ->set('form.password_confirmation', 'NewPassword123!')
            ->call('save')
            ->assertHasErrors(['form.current_password' => 'Le mot de passe actuel est incorrect.']);

        $this->assertTrue(Hash::check('password', $user->fresh()->password));
    }

    public function test_empty_payload_fails_validation(): void
    {
        $this->actingAs($this->createUser());

        Livewire::test(UpdatePassword::class)
            ->call('save')
            ->assertHasErrors([
                'form.current_password' => 'required',
                'form.password' => 'required',
            ]);
    }

    public function test_weak_password_fails_validation(): void
    {
        $this->actingAs($this->createUser());

        Livewire::test(UpdatePassword::class)
            ->set('form.current_password', 'password')
            ->set('form.password', 'short')
            ->set('form.password_confirmation', 'short')
            ->call('save')
            ->assertHasErrors(['form.password' => 'Le mot de passe doit contenir au moins 8 caractères.']);
    }

    public function test_mismatched_password_confirmation_fails_validation(): void
    {
        $this->actingAs($this->createUser());

        Livewire::test(UpdatePassword::class)
            ->set('form.current_password', 'password')
            ->set('form.password', 'NewPassword123!')
            ->set('form.password_confirmation', 'OtherPassword123!')
            ->call('save')
            ->assertHasErrors(['form.password' => 'La confirmation du mot de passe ne correspond pas.']);
    }
}
