<?php

namespace Database\Factories;

use App\Enums\ReclamationStatus;
use App\Models\Reclamation;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Reclamation>
 */
class ReclamationFactory extends Factory {

    public function definition(): array {
        return [
            'user_id' => User::factory(),
            'sujet' => fake()->sentence(4),
            'message' => fake()->paragraph(),
            'statut' => ReclamationStatus::default(),
        ];
    }
}
