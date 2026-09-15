<?php

namespace Tests\Feature;

use App\Models\SignInRequest;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class SignInApiIntegrationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Mail::fake();
        Cache::flush();

        config([
            'services.recaptcha.secret_key' => null,
            'ledgergenie.api_base_url'      => 'https://us.ledgergenie.ai/api',
            'ledgergenie.signup_success_url' => 'https://us.ledgergenie.ai/signup/complete?session_id={CHECKOUT_SESSION_ID}',
            'ledgergenie.signup_cancel_url'  => 'https://us.ledgergenie.ai/signup/canceled',
        ]);
    }

    protected function fakePlans(): void
    {
        Http::fake([
            'https://us.ledgergenie.ai/api/public/plans*' => Http::response([
                'success' => true,
                'data'    => [
                    [
                        'plan_code'     => 'cpa_monthly',
                        'plan_name'     => 'CPA Monthly',
                        'model_type'    => 'cpa',
                        'billing_cycle' => 'monthly',
                        'amount'        => '15.00',
                        'currency'      => 'USD',
                        'trial_enabled' => true,
                    ],
                    [
                        'plan_code'     => 'cpa_yearly',
                        'plan_name'     => 'CPA Yearly',
                        'model_type'    => 'cpa',
                        'billing_cycle' => 'yearly',
                        'amount'        => '150.00',
                        'currency'      => 'USD',
                        'trial_enabled' => false,
                    ],
                    [
                        'plan_code'     => 'biz_starter',
                        'plan_name'     => 'Business Starter',
                        'model_type'    => 'business',
                        'billing_cycle' => 'monthly',
                        'amount'        => '64.00',
                        'currency'      => 'USD',
                        'trial_enabled' => true,
                    ],
                    [
                        'plan_code'     => 'biz_growth',
                        'plan_name'     => 'Business Growth',
                        'model_type'    => 'business',
                        'billing_cycle' => 'monthly',
                        'amount'        => '540.00',
                        'currency'      => 'USD',
                        'trial_enabled' => false,
                    ],
                ],
            ], 200),
        ]);
    }

    protected function basePayload(array $overrides = []): array
    {
        return array_merge([
            'region'               => 'United States',
            'user_type'            => 'CPA',
            'plan'                 => 'cpa_monthly',
            'start_trial'          => false,
            'name'                 => 'Jane Smith',
            'email'                => 'jane@example.com',
            'company'              => 'Acme Inc',
            'phone'                => '+14155552671',
            'message'              => 'Local CRM note',
            'consent'              => '1',
            'g-recaptcha-response' => 'dev-bypassed-token',
        ], $overrides);
    }

    public function test_plans_proxy_returns_api_plans(): void
    {
        $this->fakePlans();

        $response = $this->getJson('/sign-in/plans/?user_type=CPA');

        $response->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonCount(2, 'plans');
    }

    public function test_cpa_paid_signup_redirects_to_checkout(): void
    {
        $this->fakePlans();

        Http::fake([
            'https://us.ledgergenie.ai/api/public/plans*' => Http::response([
                'success' => true,
                'data'    => [['plan_code' => 'cpa_yearly', 'plan_name' => 'CPA Yearly', 'billing_cycle' => 'yearly', 'amount' => '150.00', 'currency' => 'USD', 'trial_enabled' => false]],
            ], 200),
            'https://us.ledgergenie.ai/api/public/signup/cpa' => Http::response([
                'success'      => true,
                'checkout_url' => 'https://checkout.stripe.com/c/pay/cs_test_123',
                'session_id'   => 'cs_test_123',
                'plan_code'    => 'cpa_yearly',
                'is_trial'     => false,
            ], 200),
        ]);

        $response = $this->postJson('/sign-in/', $this->basePayload([
            'plan'        => 'cpa_yearly',
            'start_trial' => false,
        ]));

        $response->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('redirect_url', 'https://checkout.stripe.com/c/pay/cs_test_123');

        $this->assertDatabaseHas('sign_in_requests', [
            'plan'    => 'cpa_yearly',
            'company' => 'Acme Inc',
        ]);

        Http::assertSent(function ($request) {
            if ($request->url() !== 'https://us.ledgergenie.ai/api/public/signup/cpa') {
                return false;
            }

            $body = $request->data();

            return ($body['plan_code'] ?? null) === 'cpa_yearly'
                && ! array_key_exists('start_trial', $body)
                && ($body['company_name'] ?? null) === 'Acme Inc'
                && ! array_key_exists('message', $body);
        });
    }

    public function test_cpa_free_trial_sends_start_trial(): void
    {
        $this->fakePlans();

        Http::fake([
            'https://us.ledgergenie.ai/api/public/plans*' => Http::response([
                'success' => true,
                'data'    => [['plan_code' => 'cpa_monthly', 'plan_name' => 'CPA Monthly', 'billing_cycle' => 'monthly', 'amount' => '15.00', 'currency' => 'USD', 'trial_enabled' => true]],
            ], 200),
            'https://us.ledgergenie.ai/api/public/signup/cpa' => Http::response([
                'success'      => true,
                'checkout_url' => 'https://checkout.stripe.com/c/pay/cs_test_trial',
                'session_id'   => 'cs_test_trial',
                'is_trial'     => true,
            ], 200),
        ]);

        $response = $this->postJson('/sign-in/', $this->basePayload([
            'start_trial' => true,
        ]));

        $response->assertOk()->assertJsonPath('redirect_url', 'https://checkout.stripe.com/c/pay/cs_test_trial');

        Http::assertSent(fn ($request) => $request->url() === 'https://us.ledgergenie.ai/api/public/signup/cpa'
            && ($request->data()['start_trial'] ?? null) === true);
    }

    public function test_business_free_trial_requires_preferred_date(): void
    {
        $this->fakePlans();

        $response = $this->postJson('/sign-in/', $this->basePayload([
            'user_type'   => 'Business',
            'plan'        => 'biz_starter',
            'start_trial' => true,
        ]));

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['preferred_date']);
    }

    public function test_business_free_trial_sends_preferred_start_date(): void
    {
        $this->fakePlans();

        Http::fake([
            'https://us.ledgergenie.ai/api/public/plans*' => Http::response([
                'success' => true,
                'data'    => [['plan_code' => 'biz_starter', 'plan_name' => 'Business Starter', 'billing_cycle' => 'monthly', 'amount' => '64.00', 'currency' => 'USD', 'trial_enabled' => true]],
            ], 200),
            'https://us.ledgergenie.ai/api/public/signup/business' => Http::response([
                'success'      => true,
                'checkout_url' => 'https://checkout.stripe.com/c/pay/cs_test_biz',
                'session_id'   => 'cs_test_biz',
                'is_trial'     => true,
            ], 200),
        ]);

        $response = $this->postJson('/sign-in/', $this->basePayload([
            'user_type'      => 'Business',
            'plan'           => 'biz_starter',
            'start_trial'    => true,
            'preferred_date' => '2026-09-15',
        ]));

        $response->assertOk()->assertJsonPath('redirect_url', 'https://checkout.stripe.com/c/pay/cs_test_biz');

        Http::assertSent(fn ($request) => $request->url() === 'https://us.ledgergenie.ai/api/public/signup/business'
            && ($request->data()['preferred_start_date'] ?? null) === '2026-09-15'
            && ($request->data()['start_trial'] ?? null) === true);
    }

    public function test_invalid_plan_is_rejected(): void
    {
        $this->fakePlans();

        $response = $this->postJson('/sign-in/', $this->basePayload([
            'plan' => 'invalid_plan',
        ]));

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['plan']);
    }

    public function test_trial_not_eligible_returns_message_and_keeps_lead(): void
    {
        $this->fakePlans();

        Http::fake([
            'https://us.ledgergenie.ai/api/public/plans*' => Http::response([
                'success' => true,
                'data'    => [['plan_code' => 'cpa_monthly', 'plan_name' => 'CPA Monthly', 'billing_cycle' => 'monthly', 'amount' => '15.00', 'currency' => 'USD', 'trial_enabled' => true]],
            ], 200),
            'https://us.ledgergenie.ai/api/public/signup/cpa' => Http::response([
                'code'    => 'trial_not_eligible',
                'error'   => 'Trial already used',
            ], 409),
        ]);

        $response = $this->postJson('/sign-in/', $this->basePayload([
            'start_trial' => true,
        ]));

        $response->assertStatus(409)
            ->assertJsonPath('success', false);

        $this->assertSame(1, SignInRequest::count());
    }

    public function test_active_subscription_returns_portal_redirect(): void
    {
        $this->fakePlans();

        Http::fake([
            'https://us.ledgergenie.ai/api/public/plans*' => Http::response([
                'success' => true,
                'data'    => [['plan_code' => 'cpa_monthly', 'plan_name' => 'CPA Monthly', 'billing_cycle' => 'monthly', 'amount' => '15.00', 'currency' => 'USD', 'trial_enabled' => true]],
            ], 200),
            'https://us.ledgergenie.ai/api/public/signup/cpa' => Http::response([
                'code'       => 'active_subscription',
                'error'      => 'Already subscribed',
                'portal_url' => 'https://us.ledgergenie.ai/billing/portal',
            ], 409),
        ]);

        $response = $this->postJson('/sign-in/', $this->basePayload([
            'start_trial' => false,
        ]));

        $response->assertStatus(409)
            ->assertJsonPath('redirect_url', 'https://us.ledgergenie.ai/billing/portal');
    }

    public function test_plan_not_found_triggers_reload_plans_flag(): void
    {
        $this->fakePlans();

        Http::fake([
            'https://us.ledgergenie.ai/api/public/plans*' => Http::response([
                'success' => true,
                'data'    => [['plan_code' => 'cpa_monthly', 'plan_name' => 'CPA Monthly', 'billing_cycle' => 'monthly', 'amount' => '15.00', 'currency' => 'USD', 'trial_enabled' => true]],
            ], 200),
            'https://us.ledgergenie.ai/api/public/signup/cpa' => Http::response([
                'code'  => 'plan_not_found',
                'error' => 'Plan not found',
            ], 422),
        ]);

        $response = $this->postJson('/sign-in/', $this->basePayload([
            'start_trial' => false,
        ]));

        $response->assertStatus(422)
            ->assertJsonPath('reload_plans', true);
    }

    public function test_api_unavailable_still_stores_lead(): void
    {
        $this->fakePlans();

        Http::fake([
            'https://us.ledgergenie.ai/api/public/plans*' => Http::response([
                'success' => true,
                'data'    => [['plan_code' => 'cpa_monthly', 'plan_name' => 'CPA Monthly', 'billing_cycle' => 'monthly', 'amount' => '15.00', 'currency' => 'USD', 'trial_enabled' => true]],
            ], 200),
            'https://us.ledgergenie.ai/api/public/signup/cpa' => Http::response([], 503),
        ]);

        $response = $this->postJson('/sign-in/', $this->basePayload([
            'start_trial' => false,
        ]));

        $response->assertStatus(503);
        $this->assertSame(1, SignInRequest::count());
    }

    public function test_sign_in_requires_company_and_start_trial(): void
    {
        $response = $this->postJson('/sign-in/', []);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['region', 'user_type', 'plan', 'start_trial', 'name', 'email', 'company', 'consent', 'g-recaptcha-response']);
    }
}
