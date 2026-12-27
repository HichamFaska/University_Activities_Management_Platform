<?php

namespace Tests\Feature\Livewire;

use App\Livewire\Dashboard;
use App\Models\Filiere;
use App\Models\Student;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class DashboardTest extends TestCase {

    use LazilyRefreshDatabase;

    protected function setUp(): void {
        parent::setUp();

        $this->withoutVite();
    }

    public function test_guests_are_redirected_to_login(): void {
        $this->get(route('dashboard'))->assertRedirect(route('login'));
    }

    public function test_dashboard_displays_its_title(): void {
        $user = User::factory()->create(['is_student' => false]);

        Livewire::actingAs($user)
            ->test(Dashboard::class)
            ->assertSee('Tableau de bord')
            ->assertDontSee('Mes clubs')
            ->assertDontSee('Demandes en attente')
            ->assertDontSee('Activités validées');
    }

    public function test_student_without_filiere_sees_an_alert_on_the_dashboard(): void {
        $student = User::factory()->create(['is_student' => true]);

        Livewire::actingAs($student)
            ->test(Dashboard::class)
            ->assertSee('Filière manquante')
            ->assertDontSee('Compléter mon profil')
            ->assertSeeHtml('href="'.route('profile').'"')
            ->assertSet('needsFiliere', true);
    }

    public function test_alert_is_hidden_when_student_has_a_filiere_or_is_not_a_student(): void {
        $filiere = Filiere::create([
            'code' => 'GI',
            'name' => 'Génie informatique',
        ]);

        $studentWithFiliere = User::factory()->create(['is_student' => true]);
        Student::create([
            'user_id' => $studentWithFiliere->id,
            'filiere_id' => $filiere->id,
        ]);

        Livewire::actingAs($studentWithFiliere)
            ->test(Dashboard::class)
            ->assertDontSee('Filière manquante')
            ->assertSet('needsFiliere', false);

        $nonStudent = User::factory()->create(['is_student' => false]);

        Livewire::actingAs($nonStudent)
            ->test(Dashboard::class)
            ->assertDontSee('Filière manquante')
            ->assertSet('needsFiliere', false);
    }
}