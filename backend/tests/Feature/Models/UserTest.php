<?php

namespace Tests\Feature\Models;

use App\Enums\UserRole;
use App\Models\Club;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class UserTest extends TestCase {

    use LazilyRefreshDatabase;

    public function test_available_parrains_only_include_active_sponsors_without_club(): void
    {
        $role = Role::create(['name' => UserRole::SPONSOR->value]);

        $available = User::factory()->create(['role_id' => $role->id]);
        $assigned = User::factory()->create(['role_id' => $role->id]);
        $inactive = User::factory()->create([
            'role_id' => $role->id,
            'is_active' => false,
        ]);
        $regular = User::factory()->create();

        $this->makeClub([
            'name' => 'Football Club',
            'parrain_id' => $assigned->id,
        ]);

        $parrains = User::query()->availableParrain()->get();

        $this->assertCount(1, $parrains);
        $this->assertTrue($parrains->first()->is($available));
        $this->assertFalse($parrains->contains($assigned));
        $this->assertFalse($parrains->contains($inactive));
        $this->assertFalse($parrains->contains($regular));
    }

    public function test_available_parrain_can_ignore_the_club_being_edited(): void
    {
        $role = Role::create(['name' => UserRole::SPONSOR->value]);
        $parrain = User::factory()->create(['role_id' => $role->id]);
        $club = $this->makeClub([
            'name' => 'Football Club',
            'parrain_id' => $parrain->id,
        ]);

        $this->assertFalse(User::query()->availableParrain()->get()->contains($parrain));
        $this->assertTrue(User::query()->availableParrain($club->id)->get()->contains($parrain));
    }

    public function test_available_parrains_can_be_searched_by_name_or_email(): void
    {
        $role = Role::create(['name' => UserRole::SPONSOR->value]);

        $youssef = User::factory()->create([
            'first_name' => 'Youssef',
            'last_name' => 'Alaoui',
            'email' => 'youssef.alaoui@example.com',
            'role_id' => $role->id,
        ]);
        User::factory()->create([
            'first_name' => 'Fatima',
            'last_name' => 'Bennani',
            'email' => 'fatima.bennani@example.com',
            'role_id' => $role->id,
        ]);

        $this->assertCount(1, User::query()->availableParrain()->search('Youssef')->get());
        $this->assertCount(1, User::query()->availableParrain()->search('fatima.bennani@example.com')->get());
        $this->assertTrue(User::query()->availableParrain()->search('Youssef')->first()->is($youssef));
    }
}
