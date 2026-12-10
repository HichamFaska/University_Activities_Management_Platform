<?php

namespace Tests\Feature\Livewire\Profile;

use App\Livewire\Profile\UpdateEmail;
use Illuminate\Auth\Notifications\VerifyEmail;
use Illuminate\Support\Facades\Notification;
use Livewire\Livewire;
use Tests\Feature\Auth\AuthTestCase;

class UpdateEmailTest extends AuthTestCase
{
    public function test_email_is_prefilled_with_the_authenticated_user_email(): void
    {
        $user = $this->createUser(['email' => 'jane@example.com']);

        $this->actingAs($user);

        Livewire::test(UpdateEmail::class)
            ->assertSet('form.email', 'jane@example.com');
    }

    public function test_email_can_be_updated_with_the_current_password(): void
    {
        Notification::fake();

        $user = $this->createUser(['email' => 'jane@example.com']);

        $this->actingAs($user);

        Livewire::test(UpdateEmail::class)
            ->set('form.email', 'new@example.com')
            ->set('form.current_password', 'password')
            ->call('save')
            ->assertHasNoErrors()
            ->assertDispatched('toast-show', fn (string $name, array $params): bool => $params['slots']['text'] === 'Votre adresse e-mail a été mise à jour.' && $params['dataset']['variant'] === 'success')
            ->assertRedirect(route('profile'));

        $user->refresh();

        $this->assertSame('new@example.com', $user->email);
        $this->assertNull($user->email_verified_at);
        Notification::assertSentTo($user, VerifyEmail::class);
    }

    public function test_email_is_not_updated_with_an_incorrect_current_password(): void
    {
        $user = $this->createUser(['email' => 'jane@example.com']);

        $this->actingAs($user);

        Livewire::test(UpdateEmail::class)
            ->set('form.email', 'new@example.com')
            ->set('form.current_password', 'WrongPassword123!')
            ->call('save')
            ->assertHasErrors(['form.current_password' => 'Le mot de passe actuel est incorrect.']);

        $this->assertSame('jane@example.com', $user->fresh()->email);
    }

    public function test_email_update_rejects_an_email_already_used(): void
    {
        $user = $this->createUser(['email' => 'jane@example.com']);
        $this->createUser(['email' => 'taken@example.com']);

        $this->actingAs($user);

        Livewire::test(UpdateEmail::class)
            ->set('form.email', 'taken@example.com')
            ->set('form.current_password', 'password')
            ->call('save')
            ->assertHasErrors(['form.email' => 'unique']);
    }

    public function test_email_update_validates_email_format_and_required_password(): void
    {
        $this->actingAs($this->createUser());

        Livewire::test(UpdateEmail::class)
            ->set('form.email', 'not-an-email')
            ->set('form.current_password', '')
            ->call('save')
            ->assertHasErrors([
                'form.email' => 'email',
                'form.current_password' => 'required',
            ]);
    }
}
