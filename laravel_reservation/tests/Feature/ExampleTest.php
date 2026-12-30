<?php

namespace Tests\Feature;

use Tests\TestCase;

class ExampleTest extends TestCase
{
    public function test_root_redirects_guest_to_reservations_create(): void
    {
        $response = $this->get('/');

        $response->assertRedirect(route('reservations.create'));
    }
}
