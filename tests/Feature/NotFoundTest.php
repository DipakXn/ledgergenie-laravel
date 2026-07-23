<?php

namespace Tests\Feature;

use Tests\TestCase;

class NotFoundTest extends TestCase
{
    /**
     * Test that requesting a non-existent route returns 404 and renders custom 404 view content.
     */
    public function test_non_existent_route_returns_404_status(): void
    {
        $response = $this->get('/non-existent-page-url-path-test/');

        $response->assertStatus(404);
        $response->assertSee('Page Not Found');
        $response->assertSee('Back to Home');
        $response->assertSee('Or explore popular pages');
    }
}
