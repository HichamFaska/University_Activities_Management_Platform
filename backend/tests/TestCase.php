<?php

namespace Tests;

use App\Models\Club;
use App\Models\User;
use Illuminate\Foundation\Testing\TestCase as BaseTestCase;

abstract class TestCase extends BaseTestCase {

    protected function makeClub(array $attributes = []): Club {
        return Club::create([
            'parrain_id' => $attributes['parrain_id'] ?? User::factory()->create()->id,
            ...$attributes,
        ]);
    }
}
