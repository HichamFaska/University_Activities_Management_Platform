<?php

namespace Tests\Feature;

use Tests\TestCase;

class AboutPageTest extends TestCase {

    public function test_la_page_a_propos_est_publique(): void {
        $this->withoutVite();

        $this->get(route('about'))
            ->assertOk()
            ->assertSee('ENSET Mohammedia');
    }
}
