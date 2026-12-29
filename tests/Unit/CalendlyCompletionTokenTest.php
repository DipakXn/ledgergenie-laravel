<?php

namespace Tests\Unit;

use App\Services\Calendly\CalendlyCompletionToken;
use Tests\TestCase;

class CalendlyCompletionTokenTest extends TestCase
{
    private CalendlyCompletionToken $token;

    protected function setUp(): void
    {
        parent::setUp();

        $this->token = new CalendlyCompletionToken;
    }

    public function test_issue_and_verify_accepts_a_fresh_token(): void
    {
        $issued = $this->token->issue();

        $this->assertTrue($this->token->verify($issued));
    }

    public function test_verify_rejects_a_tampered_signature(): void
    {
        $issued = $this->token->issue();
        [$payload] = explode('.', $issued, 2);

        $this->assertFalse($this->token->verify($payload.'.bad-signature'));
    }

    public function test_verify_rejects_an_expired_token(): void
    {
        $issued = $this->token->issue();

        $this->travelTo(now()->addHours(5));

        $this->assertFalse($this->token->verify($issued));
    }

    public function test_test_bypass_token_is_accepted_only_in_testing(): void
    {
        $this->assertTrue($this->token->verify(CalendlyCompletionToken::TEST_BYPASS_TOKEN));

        $this->app['env'] = 'production';
        config(['app.env' => 'production']);

        $this->assertFalse($this->token->verify(CalendlyCompletionToken::TEST_BYPASS_TOKEN));
    }
}