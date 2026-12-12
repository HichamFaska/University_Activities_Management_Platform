<?php

namespace Tests\Feature\Livewire\Positions;

use App\Livewire\Positions\CreatePosition;
use App\Livewire\Positions\DeletePosition;
use App\Livewire\Positions\EditPosition;
use App\Livewire\Positions\IndexPosition;
use App\Models\Club;
use App\Models\Membership;
use App\Models\Permission;
use App\Models\Position;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class PositionManagementTest extends TestCase {
    use LazilyRefreshDatabase;

    protected function setUp(): void {
        parent::setUp();

        $this->withoutVite();
    }

    public function test_guests_are_redirected_to_login(): void {
        $this->get(route('positions.index'))->assertRedirect(route('login'));
        $this->get(route('positions.create'))->assertRedirect(route('login'));
    }

    public function test_administrators_can_see_the_positions_page(): void {
        $this->actingAs($this->createAdministrator())
            ->get(route('positions.index'))
            ->assertOk()
            ->assertSee('Postes');
    }

    public function test_positions_are_displayed_with_their_information(): void {
        $administrator = $this->createAdministrator();

        Position::create([
            'name' => 'Président',
            'description' => 'Représente le club.',
        ]);

        Livewire::actingAs($administrator)
            ->test(IndexPosition::class)
            ->assertSee('Président')
            ->assertSee('Représente le club.');
    }

    public function test_an_administrator_can_create_a_position(): void {
        $administrator = $this->createAdministrator();

        Livewire::actingAs($administrator)
            ->test(CreatePosition::class)
            ->set('form.name', 'Secrétaire')
            ->set('form.description', 'Rédige les comptes rendus.')
            ->call('save')
            ->assertHasNoErrors();

        $this->assertDatabaseHas('positions', [
            'name' => 'Secrétaire',
            'description' => 'Rédige les comptes rendus.',
        ]);
    }

    public function test_the_position_name_must_be_unique(): void {
        $administrator = $this->createAdministrator();

        Position::create(['name' => 'Trésorier']);

        Livewire::actingAs($administrator)
            ->test(CreatePosition::class)
            ->set('form.name', 'Trésorier')
            ->call('save')
            ->assertHasErrors(['form.name' => 'unique']);
    }

    public function test_the_position_name_is_required(): void {
        $administrator = $this->createAdministrator();

        Livewire::actingAs($administrator)
            ->test(CreatePosition::class)
            ->set('form.name', '')
            ->call('save')
            ->assertHasErrors(['form.name' => 'required']);
    }

    public function test_an_administrator_can_update_a_position(): void {
        $administrator = $this->createAdministrator();

        $position = Position::create([
            'name' => 'Ancien poste',
            'description' => 'Ancienne description.',
        ]);

        Livewire::actingAs($administrator)
            ->test(EditPosition::class, ['position' => $position])
            ->set('form.name', 'Nouveau poste')
            ->set('form.description', 'Nouvelle description.')
            ->call('save')
            ->assertHasNoErrors();

        $position->refresh();

        $this->assertSame('Nouveau poste', $position->name);
        $this->assertSame('Nouvelle description.', $position->description);
    }

    public function test_deleting_a_position_removes_its_permissions_and_mandates(): void {
        $administrator = $this->createAdministrator();

        $position = Position::create(['name' => 'Président']);
        $permission = Permission::create(['name' => 'clubs.view']);
        $club = Club::create(['name' => 'Football Club', 'slug' => 'football-club']);
        $user = User::factory()->create();

        $membership = Membership::create([
            'user_id' => $user->id,
            'club_id' => $club->id,
            'join_at' => now(),
            'status' => 'active',
        ]);

        $position->permissions()->attach($permission);
        $membership->positions()->attach($position, [
            'start_at' => now(),
        ]);

        Livewire::actingAs($administrator)
            ->test(DeletePosition::class, ['position' => $position])
            ->call('delete')
            ->assertDispatched('position-deleted');

        $this->assertDatabaseMissing('positions', ['id' => $position->id]);
        $this->assertDatabaseMissing('permission_position', [
            'position_id' => $position->id,
        ]);
        $this->assertDatabaseMissing('mandates', [
            'position_id' => $position->id,
        ]);
    }

    private function createAdministrator(): User {
        return User::factory()->admin()->create();
    }
}
