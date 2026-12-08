<?php

namespace Tests\Feature\Livewire\Profile;

use App\Livewire\Profile\DeleteAccount;
use App\Services\ProfileService;
use Illuminate\Filesystem\FilesystemAdapter;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Tests\Feature\Auth\AuthTestCase;

class DeleteAccountTest extends AuthTestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('public');
    }

    public function test_account_can_be_deleted_with_the_correct_password(): void
    {
        $user = $this->createUser();

        $this->actingAs($user);

        Livewire::test(DeleteAccount::class)
            ->set('password', 'password')
            ->call('delete')
            ->assertHasNoErrors()
            ->assertDispatched('toast-show', fn (string $name, array $params): bool => $params['slots']['text'] === 'Votre compte a été supprimé.' && $params['dataset']['variant'] === 'success')
            ->assertRedirect(route('login'));

        $this->assertSoftDeleted($user);
        $this->assertGuest();
    }

    public function test_account_is_not_deleted_with_an_incorrect_password(): void
    {
        $user = $this->createUser();

        $this->actingAs($user);

        Livewire::test(DeleteAccount::class)
            ->set('password', 'WrongPassword123!')
            ->call('delete')
            ->assertHasErrors(['password' => 'Le mot de passe est incorrect.']);

        $this->assertNotSoftDeleted($user);
        $this->assertAuthenticatedAs($user);
    }

    public function test_password_is_required(): void
    {
        $this->actingAs($this->createUser());

        Livewire::test(DeleteAccount::class)
            ->call('delete')
            ->assertHasErrors([
                'password' => 'Saisissez votre mot de passe pour confirmer la suppression de votre compte.',
            ]);
    }

    public function test_avatar_is_deleted_when_the_account_is_deleted(): void
    {
        $user = $this->createUser();
        $service = app(ProfileService::class);

        $user = $service->updateAvatar($user, UploadedFile::fake()->image('avatar.jpg'));
        $avatar = $user->avatar;

        $this->actingAs($user);

        Livewire::test(DeleteAccount::class)
            ->set('password', 'password')
            ->call('delete')
            ->assertRedirect(route('login'));

        $this->assertSoftDeleted($user);
        $this->publicDisk()->assertMissing($avatar);
    }

    private function publicDisk(): FilesystemAdapter
    {
        /** @var FilesystemAdapter $disk */
        $disk = Storage::disk('public');

        return $disk;
    }
}
