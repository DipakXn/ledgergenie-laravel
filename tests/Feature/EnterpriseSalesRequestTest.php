<?php

namespace Tests\Feature;

use App\Mail\EnterpriseSalesRequestNotification;
use App\Models\SignInRequest;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class EnterpriseSalesRequestTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Mail::fake();
        Http::preventStrayRequests();
    }

    protected function validPayload(array $overrides = []): array
    {
        return array_merge([
            'name' => 'Taylor Enterprise',
            'email' => 'taylor.enterprise@example.com',
            'company' => 'Enterprise Logistics Inc',
            'phone' => '+14155550123',
            'message' => 'We need Enterprise onboarding for 25 locations and custom reporting.',
            'consent' => '1',
            'website' => '',
            'g-recaptcha-response' => 'dev-bypassed-token',
        ], $overrides);
    }

    public function test_enterprise_sales_submission_creates_sign_in_request_without_api_call(): void
    {
        $response = $this->postJson(route('sign-in.enterprise'), $this->validPayload());

        $response->assertOk()
            ->assertJson([
                'success' => true,
                'message' => 'Thank you. Our sales team will review your requirements and contact you shortly.',
            ])
            ->assertJsonMissing(['redirect_url']);

        Http::assertNothingSent();

        $this->assertDatabaseHas('sign_in_requests', [
            'name' => 'Taylor Enterprise',
            'user_type' => 'Business',
            'plan' => 'biz_enterprise',
            'company' => 'Enterprise Logistics Inc',
        ]);

        $request = SignInRequest::first();
        $this->assertTrue($request->isEnterpriseSalesRequest());
        $this->assertSame('Enterprise (biz_enterprise)', $request->planDisplayLabel());

        Mail::assertSent(EnterpriseSalesRequestNotification::class, function (EnterpriseSalesRequestNotification $mail) use ($request) {
            return $mail->signInRequest->is($request);
        });

        Mail::assertNotSent(\App\Mail\SignInRequestNotification::class);
    }

    public function test_enterprise_sales_requires_message_and_company(): void
    {
        $response = $this->postJson(route('sign-in.enterprise'), $this->validPayload([
            'message' => 'short',
            'company' => '',
        ]));

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['message', 'company']);

        Http::assertNothingSent();
        $this->assertDatabaseCount('sign_in_requests', 0);
        Mail::assertNothingSent();
    }

    public function test_enterprise_sales_rejects_honeypot(): void
    {
        $response = $this->postJson(route('sign-in.enterprise'), $this->validPayload([
            'website' => 'https://spam.example',
        ]));

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['website']);

        Http::assertNothingSent();
        $this->assertDatabaseCount('sign_in_requests', 0);
    }
}
