<?php

namespace Tests\Unit;

use App\Services\RecaptchaService;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class RecaptchaServiceTest extends TestCase
{
    private RecaptchaService $service;

    protected function setUp(): void
    {
        parent::setUp();

        $this->service = new RecaptchaService;
        Http::preventStrayRequests();
    }

    /**
     * @param  string|array<int, string>  $environment
     */
    private function withAppEnvironment(string|array $environment, callable $callback): void
    {
        $previous = config('app.env');
        config(['app.env' => is_array($environment) ? $environment[0] : $environment]);

        try {
            $callback();
        } finally {
            config(['app.env' => $previous]);
        }
    }

    public function test_dev_bypass_token_is_allowed_in_testing_environment(): void
    {
        $this->withAppEnvironment('testing', function () {
            config(['services.recaptcha.secret_key' => null]);

            $this->assertTrue($this->service->verify('dev-bypassed-token'));
        });
    }

    public function test_dev_bypass_token_is_allowed_in_local_environment(): void
    {
        $this->withAppEnvironment('local', function () {
            config(['services.recaptcha.secret_key' => null]);

            $this->assertTrue($this->service->verify('dev-bypassed-token'));
        });
    }

    public function test_dev_bypass_token_is_rejected_in_production_environment(): void
    {
        $this->withAppEnvironment('production', function () {
            config(['services.recaptcha.secret_key' => 'production-secret']);

            $this->assertFalse($this->service->verify('dev-bypassed-token'));
        });
    }

    public function test_missing_secret_fails_verification_in_production(): void
    {
        $this->withAppEnvironment('production', function () {
            config(['services.recaptcha.secret_key' => null]);

            $this->assertFalse($this->service->verify('any-token'));
        });
    }

    public function test_missing_secret_allows_verification_in_local_only(): void
    {
        $this->withAppEnvironment('local', function () {
            config(['services.recaptcha.secret_key' => null]);

            $this->assertTrue($this->service->verify('any-non-bypass-token'));
        });
    }

    public function test_missing_secret_fails_in_testing_without_dev_bypass_token(): void
    {
        $this->withAppEnvironment('testing', function () {
            config(['services.recaptcha.secret_key' => null]);

            $this->assertFalse($this->service->verify('real-token'));
        });
    }

    public function test_production_verification_succeeds_when_google_returns_success(): void
    {
        $this->withAppEnvironment('production', function () {
            config(['services.recaptcha.secret_key' => 'production-secret']);

            Http::fake([
                config('services.recaptcha.verify_url') => Http::response(['success' => true], 200),
            ]);

            $this->assertTrue($this->service->verify('valid-token-from-client'));
        });
    }

    public function test_production_verification_fails_when_google_returns_failure(): void
    {
        $this->withAppEnvironment('production', function () {
            config(['services.recaptcha.secret_key' => 'production-secret']);

            Http::fake([
                config('services.recaptcha.verify_url') => Http::response(['success' => false], 200),
            ]);

            $this->assertFalse($this->service->verify('invalid-token'));
        });
    }

    public function test_blank_token_fails_when_secret_is_configured(): void
    {
        $this->withAppEnvironment('production', function () {
            config(['services.recaptcha.secret_key' => 'production-secret']);

            $this->assertFalse($this->service->verify(''));
            $this->assertFalse($this->service->verify(null));
        });
    }
}