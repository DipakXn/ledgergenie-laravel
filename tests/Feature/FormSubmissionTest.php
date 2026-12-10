<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Routing\Middleware\ThrottleRequests;
use Tests\TestCase;

class FormSubmissionTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutMiddleware(ThrottleRequests::class);
    }

    public function test_contact_form_requires_valid_data(): void
    {
        $response = $this->postJson('/contact-us/', []);

        $response->assertStatus(422);
        $response->assertJsonValidationErrors(['name', 'email', 'message', 'consent', 'g-recaptcha-response']);
    }

    public function test_book_demo_form_requires_valid_data(): void
    {
        $response = $this->postJson('/book-demo/', []);

        $response->assertStatus(422);
        $response->assertJsonValidationErrors(['region', 'user_type', 'preferred_date', 'preferred_time', 'name', 'email', 'consent', 'g-recaptcha-response']);
        $response->assertJsonMissingValidationErrors(['plan']);
    }

    public function test_sign_in_form_requires_valid_data(): void
    {
        $response = $this->postJson('/sign-in/', []);

        $response->assertStatus(422);
        $response->assertJsonValidationErrors(['region', 'user_type', 'plan', 'name', 'email', 'company', 'consent', 'g-recaptcha-response']);
        $response->assertJsonMissingValidationErrors(['preferred_date', 'start_trial', 'phone']);
    }
}
