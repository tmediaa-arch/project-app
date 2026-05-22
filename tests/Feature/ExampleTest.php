<?php

namespace Tests\Feature;

// use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    /**
     * ریشهٔ دامنهٔ مرکزی باید به پنلِ landlord هدایت شود.
     */
    public function test_root_redirects_to_landlord_panel(): void
    {
        $response = $this->get('/');

        $response->assertRedirect('/landlord');
    }
}
