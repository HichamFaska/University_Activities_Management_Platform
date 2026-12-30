<?php

namespace Tests\Feature\Livewire\Clubs;

use App\Enums\MemberStatus;
use App\Enums\RolePermission;
use App\Models\Filiere;
use App\Models\Mandate;
use App\Models\Permission;
use App\Models\Position;
use App\Models\Role;
use App\Models\Student;
use App\Models\User;
use App\Services\Authorization\Role\RolePermissionCacheService;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class ClubTrombinoscopeTest extends TestCase {

    use LazilyRefreshDatabase;

    protected function setUp(): void {
        parent::setUp();

        $this->withoutVite();
    }

    public function test_guests_are_redirected_to_login(): void {
        $club = $this->makeClub(['name' => 'Club Informatique']);

        $this->get(route('clubs.trombinoscope', $club))
            ->assertRedirect(route('login'));
    }

    public function test_users_without_trombinoscope_permission_cannot_access_the_trombinoscope(): void {
        $club = $this->makeClub(['name' => 'Club Informatique']);
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get(route('clubs.trombinoscope', $club))
            ->assertForbidden();

        $memberViewer = $this->userWithPermissions(RolePermission::MEMBERS_VIEW);

        $this->actingAs($memberViewer)
            ->get(route('clubs.trombinoscope', $club))
            ->assertForbidden();
    }

    public function test_trombinoscope_lists_active_members_with_their_position_and_filiere(): void {
        $admin = $this->userWithPermissions(
            RolePermission::CLUBS_VIEW,
            RolePermission::MEMBERS_VIEW,
            RolePermission::MEMBERS_GENERATE_TROMBINOSCOPE,
        );

        $club = $this->makeClub([
            'name' => 'Club Informatique',
            'acronym' => 'CI',
        ]);

        $filiere = Filiere::create([
            'code' => 'INFO',
            'name' => 'Informatique',
        ]);

        $president = User::factory()->create([
            'first_name' => 'Amina',
            'last_name' => 'Benali',
            'is_student' => true,
        ]);

        $club->users()->attach($president->id, [
            'join_at' => today()->toDateString(),
            'status' => MemberStatus::ACTIVE->value,
        ]);

        Student::create([
            'user_id' => $president->id,
            'filiere_id' => $filiere->id,
        ]);

        $position = Position::firstOrCreate(['name' => 'Président']);

        Mandate::create([
            'user_id' => $president->id,
            'club_id' => $club->id,
            'position_id' => $position->id,
            'start_at' => today()->subMonth()->toDateString(),
            'end_at' => today()->addYear()->toDateString(),
        ]);

        $simpleMember = User::factory()->create([
            'first_name' => 'Youssef',
            'last_name' => 'Amrani',
        ]);

        $club->users()->attach($simpleMember->id, [
            'join_at' => today()->toDateString(),
            'status' => MemberStatus::ACTIVE->value,
        ]);

        $pending = User::factory()->create([
            'first_name' => 'Karim',
            'last_name' => 'Pending',
        ]);

        $club->users()->attach($pending->id, [
            'status' => MemberStatus::PENDING->value,
        ]);

        $inactive = User::factory()->create([
            'first_name' => 'Sofia',
            'last_name' => 'Inactive',
        ]);

        $club->users()->attach($inactive->id, [
            'join_at' => today()->subYear()->toDateString(),
            'left_at' => today()->subMonth()->toDateString(),
            'status' => MemberStatus::INACTIVE->value,
        ]);

        $this->actingAs($admin)
            ->get(route('clubs.show', $club))
            ->assertOk()
            ->assertSee('Trombinoscope');

        $this->actingAs($admin)
            ->get(route('clubs.members', $club))
            ->assertOk()
            ->assertSee('Trombinoscope');

        $this->actingAs($admin)
            ->get(route('clubs.trombinoscope', $club))
            ->assertOk()
            ->assertSee('Trombinoscope')
            ->assertSee('Club Informatique')
            ->assertSee('CI')
            ->assertSeeInOrder(['Bureau du club', 'Amina Benali', 'Président', 'Membres', 'Youssef Amrani'])
            ->assertSee('INFO')
            ->assertSee("window.addEventListener('load', () => window.print())", false)
            ->assertDontSee('Karim Pending')
            ->assertDontSee('Sofia Inactive');
    }

    public function test_trombinoscope_displays_an_empty_state_when_there_are_no_active_members(): void {
        $admin = $this->userWithPermissions(
            RolePermission::CLUBS_VIEW,
            RolePermission::MEMBERS_VIEW,
            RolePermission::MEMBERS_GENERATE_TROMBINOSCOPE,
        );

        $club = $this->makeClub(['name' => 'Club Vide']);

        $this->actingAs($admin)
            ->get(route('clubs.trombinoscope', $club))
            ->assertOk()
            ->assertSee('Aucun membre du bureau pour le moment.')
            ->assertSee('Aucun membre actif dans ce club pour le moment.');
    }

    private function userWithPermissions(RolePermission ...$permissions): User {
        $role = Role::create(['name' => 'Role '.uniqid()]);

        foreach ($permissions as $permission) {
            $model = Permission::firstOrCreate(['name' => $permission->value]);
            $role->permissions()->attach($model);
        }

        app(RolePermissionCacheService::class)->forget($role);

        return User::factory()->create(['role_id' => $role->id]);
    }
}
