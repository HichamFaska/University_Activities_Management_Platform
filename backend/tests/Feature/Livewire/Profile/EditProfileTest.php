<?php

namespace Tests\Feature\Livewire\Profile;

use App\Livewire\Profile\EditProfile;
use App\Models\Filiere;
use App\Models\Student;
use App\Models\User;
use App\Services\ProfileService;
use Illuminate\Filesystem\FilesystemAdapter;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Tests\Feature\Auth\AuthTestCase;

class EditProfileTest extends AuthTestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('public');
    }

    public function test_profile_page_redirects_guests_to_login(): void
    {
        $this->get(route('profile'))->assertRedirect(route('login'));
    }

    public function test_profile_page_renders_for_authenticated_users(): void
    {
        $this->actingAs($this->createUser())
            ->get(route('profile'))
            ->assertOk()
            ->assertSee('Mon profil');
    }

    public function test_profile_form_is_prefilled_with_the_authenticated_user(): void
    {
        $user = $this->createUser([
            'first_name' => 'Jane',
            'last_name' => 'Doe',
            'email' => 'jane@example.com',
            'phone' => '+33123456789',
        ]);

        $this->actingAs($user);

        Livewire::test(EditProfile::class)
            ->assertSet('form.first_name', 'Jane')
            ->assertSet('form.last_name', 'Doe')
            ->assertSet('form.phone', '+33123456789');
    }

    public function test_profile_can_be_updated(): void
    {
        $user = $this->createUser(['email' => 'jane@example.com']);
        $filiere = $this->createFiliere();

        $this->actingAs($user);

        Livewire::test(EditProfile::class)
            ->set('form.first_name', 'Ada')
            ->set('form.last_name', 'Lovelace')
            ->set('form.phone', '+33123456789')
            ->set('form.filiere_id', $filiere->id)
            ->call('save')
            ->assertHasNoErrors()
            ->assertDispatched('toast-show', fn (string $name, array $params): bool => $params['slots']['text'] === 'Votre profil a été mis à jour.' && $params['dataset']['variant'] === 'success')
            ->assertRedirect(route('profile'));

        $user->refresh();

        $this->assertSame('Ada', $user->first_name);
        $this->assertSame('Lovelace', $user->last_name);
        $this->assertSame('jane@example.com', $user->email);
        $this->assertSame('+33123456789', $user->phone);
    }

    public function test_profile_update_rejects_a_phone_already_used(): void
    {
        $user = $this->createUser(['phone' => '+33111111111']);
        $other = $this->createUser(['phone' => '+33222222222']);
        $filiere = $this->createFiliere();

        $this->actingAs($user);

        Livewire::test(EditProfile::class)
            ->set('form.phone', $other->phone)
            ->set('form.filiere_id', $filiere->id)
            ->call('save')
            ->assertHasErrors(['form.phone' => 'unique']);
    }

    public function test_profile_update_keeps_the_current_phone(): void
    {
        $user = $this->createUser(['phone' => '+33111111111']);
        $filiere = $this->createFiliere();

        $this->actingAs($user);

        Livewire::test(EditProfile::class)
            ->set('form.phone', '+33111111111')
            ->set('form.filiere_id', $filiere->id)
            ->call('save')
            ->assertHasNoErrors();
    }

    public function test_profile_update_stores_an_empty_phone_as_null(): void
    {
        $user = $this->createUser(['phone' => '+33111111111']);
        $filiere = $this->createFiliere();

        $this->actingAs($user);

        Livewire::test(EditProfile::class)
            ->set('form.phone', '')
            ->set('form.filiere_id', $filiere->id)
            ->call('save')
            ->assertHasNoErrors();

        $this->assertNull($user->refresh()->phone);
    }

    public function test_profile_update_validates_required_fields(): void
    {
        $this->actingAs($this->createUser());

        Livewire::test(EditProfile::class)
            ->set('form.first_name', '')
            ->set('form.last_name', '')
            ->call('save')
            ->assertHasErrors([
                'form.first_name' => 'required',
                'form.last_name' => 'required',
                'form.filiere_id' => 'required',
            ]);
    }

    public function test_avatar_can_be_uploaded_separately_from_profile_information(): void
    {
        $user = $this->createUser();

        $this->actingAs($user);

        Livewire::test(EditProfile::class)
            ->set('avatarForm.avatar', UploadedFile::fake()->image('avatar.jpg'))
            ->call('saveAvatar')
            ->assertHasNoErrors()
            ->assertRedirect(route('profile'));

        $user->refresh();

        $this->assertNotNull($user->avatar);
        $this->assertStringStartsWith('avatars/', $user->avatar);
        $this->publicDisk()->assertExists($user->avatar);
    }

    public function test_avatar_upload_rejects_non_image_files(): void
    {
        $this->actingAs($this->createUser());

        Livewire::test(EditProfile::class)
            ->set('avatarForm.avatar', UploadedFile::fake()->create('document.pdf', 100, 'application/pdf'))
            ->call('saveAvatar')
            ->assertHasErrors(['avatarForm.avatar' => 'image']);
    }

    public function test_avatar_can_be_deleted(): void
    {
        $user = $this->createUser();
        $service = app(ProfileService::class);

        $user = $service->updateAvatar($user, UploadedFile::fake()->image('avatar.jpg'));
        $avatar = $user->avatar;

        $this->actingAs($user);

        Livewire::test(EditProfile::class)
            ->call('deleteAvatar')
            ->assertDispatched('toast-show', fn (string $name, array $params): bool => $params['slots']['text'] === 'Votre avatar a été supprimé.' && $params['dataset']['variant'] === 'success')
            ->assertRedirect(route('profile'));

        $this->publicDisk()->assertMissing($avatar);
        $this->assertNull($user->fresh()->avatar);
    }

    public function test_selecting_a_filiere_creates_a_student_record(): void
    {
        $user = $this->createUser();
        $filiere = Filiere::create(['code' => 'GLSID', 'name' => 'Génie Logiciel']);

        $this->actingAs($user);

        Livewire::test(EditProfile::class)
            ->assertSee('Filière')
            ->set('form.filiere_id', $filiere->id)
            ->call('save')
            ->assertHasNoErrors();

        $this->assertDatabaseHas('students', [
            'user_id' => $user->id,
            'filiere_id' => $filiere->id,
        ]);
    }

    public function test_updating_the_filiere_updates_the_existing_student_record(): void
    {
        $user = $this->createUser();
        $first = Filiere::create(['code' => 'GLSID', 'name' => 'Génie Logiciel']);
        $second = Filiere::create(['code' => 'BDCC', 'name' => 'Big Data']);
        Student::create(['user_id' => $user->id, 'filiere_id' => $first->id]);

        $this->actingAs($user);

        Livewire::test(EditProfile::class)
            ->assertSet('form.filiere_id', $first->id)
            ->set('form.filiere_id', $second->id)
            ->call('save')
            ->assertHasNoErrors();

        $this->assertDatabaseCount('students', 1);
        $this->assertDatabaseHas('students', [
            'user_id' => $user->id,
            'filiere_id' => $second->id,
        ]);
    }

    public function test_clearing_the_filiere_is_rejected_and_keeps_the_student_record(): void
    {
        $user = $this->createUser();
        $filiere = Filiere::create(['code' => 'GLSID', 'name' => 'Génie Logiciel']);
        Student::create(['user_id' => $user->id, 'filiere_id' => $filiere->id]);

        $this->actingAs($user);

        Livewire::test(EditProfile::class)
            ->set('form.filiere_id', null)
            ->call('save')
            ->assertHasErrors(['form.filiere_id' => 'required']);

        $this->assertDatabaseHas('students', [
            'user_id' => $user->id,
            'filiere_id' => $filiere->id,
        ]);
    }

    private function createFiliere(string $code = 'GLSID', string $name = 'Génie Logiciel'): Filiere
    {
        return Filiere::create(['code' => $code, 'name' => $name]);
    }

    public function test_non_students_cannot_see_or_set_a_filiere(): void
    {
        $user = User::factory()->create(['is_student' => false]);
        $filiere = Filiere::create(['code' => 'GLSID', 'name' => 'Génie Logiciel']);

        $this->actingAs($user);

        Livewire::test(EditProfile::class)
            ->assertDontSee('Filière')
            ->set('form.filiere_id', $filiere->id)
            ->call('save')
            ->assertHasNoErrors();

        $this->assertDatabaseMissing('students', ['user_id' => $user->id]);
    }

    private function publicDisk(): FilesystemAdapter
    {
        /** @var FilesystemAdapter $disk */
        $disk = Storage::disk('public');

        return $disk;
    }
}
