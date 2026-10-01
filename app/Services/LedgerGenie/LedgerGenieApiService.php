<?php

namespace App\Services\LedgerGenie;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Throwable;

class LedgerGenieApiService
{
    public function modelTypeForUserType(string $userType): string
    {
        return $userType === 'Business' ? 'business' : 'cpa';
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public function getPlans(string $userType, bool $forceRefresh = false): array
    {
        $modelType = $this->modelTypeForUserType($userType);
        $cacheKey = "ledgergenie.plans.{$modelType}";

        if ($forceRefresh) {
            Cache::forget($cacheKey);
        }

        return Cache::remember($cacheKey, config('ledgergenie.plans_cache_ttl', 300), function () use ($modelType) {
            $response = Http::acceptJson()
                ->connectTimeout(config('ledgergenie.connect_timeout', 10))
                ->timeout(config('ledgergenie.timeout', 30))
                ->get($this->apiUrl('/public/plans'), [
                    'model_type' => $modelType,
                ]);

            if (! $response->successful()) {
                Log::warning('LedgerGenie plans request failed', [
                    'model_type' => $modelType,
                    'status'     => $response->status(),
                ]);

                return [];
            }

            $json = $response->json();
            $plans = is_array($json['data'] ?? null) ? $json['data'] : [];

            return array_values(array_filter($plans, function (array $plan) use ($modelType): bool {
                if (($plan['billing_cycle'] ?? '') === 'one_time') {
                    return false;
                }

                if (isset($plan['model_type'])) {
                    return ($plan['model_type'] ?? '') === $modelType;
                }

                $prefix = $modelType === 'business' ? 'biz_' : 'cpa_';

                return str_starts_with((string) ($plan['plan_code'] ?? ''), $prefix);
            }));
        });
    }

    /**
     * @return array<int, array{plan_code: string, label: string, trial_enabled: bool, billing_cycle: string}>
     */
    public function getPlanOptions(string $userType, bool $forceRefresh = false): array
    {
        return array_map(function (array $plan): array {
            $currency = $plan['currency'] ?? 'USD';
            $amount = $plan['amount'] ?? '';
            $name = $plan['plan_name'] ?? ($plan['plan_code'] ?? '');
            $cycle = $plan['billing_cycle'] ?? '';

            return [
                'plan_code'     => (string) ($plan['plan_code'] ?? ''),
                'label'         => trim("{$name} — {$currency} {$amount}" . ($cycle ? " ({$cycle})" : '')),
                'trial_enabled' => (bool) ($plan['trial_enabled'] ?? false),
                'billing_cycle' => (string) $cycle,
            ];
        }, $this->getPlans($userType, $forceRefresh));
    }

    public function planCodeIsValid(string $userType, string $planCode): bool
    {
        foreach ($this->getPlans($userType) as $plan) {
            if (($plan['plan_code'] ?? '') === $planCode) {
                return true;
            }
        }

        return false;
    }

    public function isTrialEligiblePlan(string $userType, string $planCode): bool
    {
        if ($this->isEnterprisePlanCode($planCode)) {
            return false;
        }

        $modelType = $this->modelTypeForUserType($userType);
        $eligiblePlan = config("ledgergenie.trial_plan_codes.{$modelType}");

        return is_string($eligiblePlan) && $eligiblePlan === $planCode;
    }

    public function isEnterprisePlanCode(string $planCode): bool
    {
        return $planCode === config('ledgergenie.enterprise_plan_code', 'biz_enterprise');
    }

    public function invalidatePlansCache(string $userType): void
    {
        Cache::forget('ledgergenie.plans.' . $this->modelTypeForUserType($userType));
    }

    /**
     * @param  array<string, mixed>  $payload
     */
    public function enterpriseInquiry(array $payload): LedgerGenieSignupResult
    {
        $url = $this->apiUrl('/public/enterprise/inquiry');

        try {
            $response = Http::acceptJson()
                ->asJson()
                ->connectTimeout(config('ledgergenie.connect_timeout', 10))
                ->timeout(config('ledgergenie.timeout', 30))
                ->post($url, $payload);
        } catch (ConnectionException $e) {
            Log::error('LedgerGenie enterprise inquiry connection failed', [
                'error' => $e->getMessage(),
            ]);

            return new LedgerGenieSignupResult(
                successful: false,
                httpStatus: 0,
                errorMessage: 'Unable to submit your request. Please try again.',
            );
        } catch (Throwable $e) {
            Log::error('LedgerGenie enterprise inquiry failed', [
                'error' => $e->getMessage(),
            ]);

            return new LedgerGenieSignupResult(
                successful: false,
                httpStatus: 0,
                errorMessage: 'Unable to submit your request. Please try again.',
            );
        }

        $json = $response->json();
        $data = is_array($json) ? $json : [];
        $status = $response->status();

        if ($response->successful() && ($data['success'] ?? false) === true) {
            return new LedgerGenieSignupResult(
                successful: true,
                httpStatus: $status,
                data: $data,
            );
        }

        $errorCode = strtolower((string) ($data['code'] ?? ''));
        $errorMessage = (string) ($data['error'] ?? $data['message'] ?? 'Unable to submit your request. Please try again.');
        $errorField = is_string($data['field'] ?? null) ? $data['field'] : null;

        return new LedgerGenieSignupResult(
            successful: false,
            httpStatus: $status,
            data: $data,
            errorCode: $errorCode !== '' ? $errorCode : null,
            errorMessage: $errorMessage,
            errorField: $errorField,
        );
    }

    /**
     * @param  array<string, mixed>  $payload
     */
    public function signup(string $userType, array $payload): LedgerGenieSignupResult
    {
        $modelType = $this->modelTypeForUserType($userType);
        $url = $this->apiUrl("/public/signup/{$modelType}");

        try {
            $response = Http::acceptJson()
                ->asJson()
                ->connectTimeout(config('ledgergenie.connect_timeout', 10))
                ->timeout(config('ledgergenie.timeout', 30))
                ->post($url, $payload);
        } catch (ConnectionException $e) {
            Log::error('LedgerGenie signup connection failed', [
                'model_type' => $modelType,
                'error'      => $e->getMessage(),
            ]);

            return new LedgerGenieSignupResult(
                successful: false,
                httpStatus: 0,
                errorMessage: 'Unable to complete signup. Please try again.',
            );
        } catch (Throwable $e) {
            Log::error('LedgerGenie signup failed', [
                'model_type' => $modelType,
                'error'      => $e->getMessage(),
            ]);

            return new LedgerGenieSignupResult(
                successful: false,
                httpStatus: 0,
                errorMessage: 'Unable to complete signup. Please try again.',
            );
        }

        $json = $response->json();
        $data = is_array($json) ? $json : [];
        $status = $response->status();

        if ($response->successful()) {
            return new LedgerGenieSignupResult(
                successful: true,
                httpStatus: $status,
                data: $data,
            );
        }

        $errorCode = strtolower((string) ($data['code'] ?? ''));
        $errorMessage = (string) ($data['error'] ?? $data['message'] ?? 'Signup failed. Please try again.');
        $errorField = is_string($data['field'] ?? null) ? $data['field'] : null;

        if ($errorField === null && is_array($data['field_errors'] ?? null)) {
            foreach ($data['field_errors'] as $field => $messages) {
                if (is_string($field) && ! is_numeric($field)) {
                    $errorField = $field;
                    $errorMessage = is_array($messages) ? implode(' ', $messages) : (string) $messages;
                    break;
                }
            }
        }

        if ($errorField === null && is_array($data['errors'] ?? null)) {
            foreach ($data['errors'] as $field => $messages) {
                if (is_string($field) && ! is_numeric($field)) {
                    $errorField = $field;
                    $errorMessage = is_array($messages) ? implode(' ', $messages) : (string) $messages;
                    break;
                }
            }
        }

        $shouldReloadPlans = in_array($errorCode, ['plan_not_found', 'invalid_plan_for_path'], true);

        return new LedgerGenieSignupResult(
            successful: false,
            httpStatus: $status,
            data: $data,
            errorCode: $errorCode !== '' ? $errorCode : null,
            errorMessage: $errorMessage,
            errorField: $errorField,
            portalUrl: is_string($data['portal_url'] ?? null) ? $data['portal_url'] : null,
            shouldReloadPlans: $shouldReloadPlans,
        );
    }

    public function isSafeRedirectUrl(?string $url): bool
    {
        if (blank($url)) {
            return false;
        }

        $host = parse_url($url, PHP_URL_HOST);

        if (! is_string($host) || $host === '') {
            return false;
        }

        foreach (config('ledgergenie.allowed_redirect_hosts', []) as $allowedHost) {
            if ($host === $allowedHost || str_ends_with($host, '.' . $allowedHost)) {
                return true;
            }
        }

        return false;
    }

    protected function apiUrl(string $path): string
    {
        return rtrim(config('ledgergenie.api_base_url'), '/') . '/' . ltrim($path, '/');
    }
}
