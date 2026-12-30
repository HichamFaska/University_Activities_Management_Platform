<?php

namespace Tests\Feature\Policies;

use App\Enums\ReclamationStatus;
use App\Enums\UserRole;
use App\Models\Reclamation;
use App\Models\Role;
use App\Models\User;
use Database\Seeders\PermissionSeeder;
use Database\Seeders\RolePermissionSeeder;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class ReclamationPolicyTest extends TestCase {

    use LazilyRefreshDatabase;

    protected function setUp(): void {
        parent::setUp();

        $this->seed([RoleSeeder::class, PermissionSeeder::class, RolePermissionSeeder::class]);
    }

    public function test_une_nouvelle_reclamation_est_en_attente(): void {
        $reclamation = Reclamation::create([
            'user_id' => User::factory()->create()->id,
            'sujet' => 'Salle',
            'message' => 'Salle fermée.',
            'statut' => ReclamationStatus::RESOLUE, // ignoré : non assignable
        ]);

        $this->assertSame(ReclamationStatus::EN_ATTENTE, $reclamation->refresh()->statut);
    }

    public function test_un_utilisateur_ne_gere_que_ses_reclamations(): void {
        $author = $this->userWithRole(UserRole::USER);
        $other = $this->userWithRole(UserRole::USER);
        $reclamation = Reclamation::factory()->create(['user_id' => $author->id]);

        $this->assertTrue($author->can('create', Reclamation::class));

        foreach (['view', 'update', 'delete'] as $ability) {
            $this->assertTrue($author->can($ability, $reclamation), $ability);
            $this->assertFalse($other->can($ability, $reclamation), $ability);
        }

        $this->assertFalse($author->can('process', $reclamation));
    }

    public function test_une_reclamation_prise_en_charge_est_figee_pour_son_auteur(): void {
        $author = $this->userWithRole(UserRole::USER);
        $reclamation = Reclamation::factory()->create([
            'user_id' => $author->id,
            'statut' => ReclamationStatus::EN_COURS,
        ]);

        $this->assertTrue($author->can('view', $reclamation));
        $this->assertFalse($author->can('update', $reclamation));
        $this->assertFalse($author->can('delete', $reclamation));
    }

    public function test_les_gestionnaires_consultent_traitent_et_suppriment(): void {
        $reclamation = Reclamation::factory()->create();

        foreach ([UserRole::ADMIN, UserRole::EXTRACURRICULAR_MANAGER] as $role) {
            $manager = $this->userWithRole($role);

            $this->assertTrue($manager->can('view', $reclamation));
            $this->assertTrue($manager->can('process', $reclamation));
            $this->assertTrue($manager->can('delete', $reclamation));
            $this->assertFalse($manager->can('update', $reclamation));
        }
    }

    public function test_sans_permission_tout_est_refuse(): void {
        $user = User::factory()->create([
            'role_id' => Role::create(['name' => 'Sans droits'])->id,
        ]);
        $reclamation = Reclamation::factory()->create(['user_id' => $user->id]);

        $this->assertFalse($user->can('viewAny', Reclamation::class));
        $this->assertFalse($user->can('create', Reclamation::class));

        foreach (['view', 'update', 'delete', 'process'] as $ability) {
            $this->assertFalse($user->can($ability, $reclamation), $ability);
        }
    }

    private function userWithRole(UserRole $role): User {
        return User::factory()->create([
            'role_id' => Role::where('name', $role->value)->firstOrFail()->id,
        ]);
    }
}
