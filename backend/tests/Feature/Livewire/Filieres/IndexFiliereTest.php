<?php

namespace Tests\Feature\Livewire\Filieres;

use App\Livewire\Filieres\IndexFiliere;
use App\Models\Filiere;
use App\Models\Student;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class IndexFiliereTest extends TestCase
{
    use LazilyRefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
    }

    public function test_guests_are_redirected_to_login(): void
    {
        $this->get(route('filieres.index'))->assertRedirect(route('login'));
    }

    public function test_authenticated_users_can_see_the_filieres_page(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get(route('filieres.index'))
            ->assertOk()
            ->assertSee('Filières');
    }

    public function test_filieres_are_displayed_with_students_count(): void
    {
        $user = User::factory()->create();

        $filiere = Filiere::create([
            'code' => 'GLSID',
            'name' => 'Génie du Logiciel et des Systèmes Informatiques Distribués',
        ]);

        Student::create([
            'user_id' => User::factory()->create()->id,
            'filiere_id' => $filiere->id,
        ]);

        Livewire::actingAs($user)
            ->test(IndexFiliere::class)
            ->assertSee('GLSID')
            ->assertSee('Génie du Logiciel')
            ->assertSee('1');
    }

    public function test_filieres_can_be_searched_by_code_or_name(): void
    {
        $user = User::factory()->create();

        Filiere::create(['code' => 'GLSID', 'name' => 'Génie Logiciel']);
        Filiere::create(['code' => 'BDCC', 'name' => 'Big Data et Cloud Computing']);

        Livewire::actingAs($user)
            ->test(IndexFiliere::class)
            ->set('search', 'GLSID')
            ->assertSee('GLSID')
            ->assertDontSee('BDCC')
            ->set('search', 'Big Data')
            ->assertSee('BDCC')
            ->assertDontSee('GLSID');
    }

    public function test_search_can_be_reset(): void
    {
        $user = User::factory()->create();

        Filiere::create(['code' => 'GLSID', 'name' => 'Génie Logiciel']);
        Filiere::create(['code' => 'BDCC', 'name' => 'Big Data et Cloud Computing']);

        Livewire::actingAs($user)
            ->test(IndexFiliere::class)
            ->set('search', 'GLSID')
            ->call('resetFilters')
            ->assertSet('search', '')
            ->assertSee('GLSID')
            ->assertSee('BDCC');
    }
}
