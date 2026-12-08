<?php

namespace App\Http\Controllers;

use App\Enums\NotificationKey;
use App\Http\Requests\StoreSignInRequest;
use App\Mail\SignInRequestNotification;
use App\Models\SignInRequest;
use App\Services\LedgerGenie\LedgerGenieApiService;
use App\Services\LedgerGenie\LedgerGenieSignupResult;
use App\Services\Mail\MailErrorSanitizer;
use App\Services\Mail\NotificationRecipientResolver;
use App\Services\Mail\OutboundMail;
use App\Support\RegionCodeMapper;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Throwable;

class SignInController extends Controller
{
    public function __construct(
        protected LedgerGenieApiService $ledgerGenieApi,
    ) {}

    /**
     * Proxy LedgerGenie public plans for the sign-in modal.
     */
    public function plans(Request $request): JsonResponse
    {
        $userType = $request->query('user_type', 'CPA');

        if (! in_array($userType, ['CPA', 'Business'], true)) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid user type.',
            ], 422);
        }

        $forceRefresh = $request->boolean('refresh');

        return response()->json([
            'success' => true,
            'plans'   => $this->ledgerGenieApi->getPlanOptions($userType, $forceRefresh),
        ]);
    }

    /**
     * Store a sign-in request and initiate LedgerGenie checkout when applicable.
     */
    public function store(StoreSignInRequest $request): JsonResponse
    {
        $validated = $request->validated();
        $startTrial = (bool) ($validated['start_trial'] ?? false);
        $planCode = $validated['plan'];
        $userType = $validated['user_type'];

        try {
            $signInRequest = SignInRequest::create([
                'region'         => $validated['region'],
                'user_type'      => $userType,
                'plan'           => $planCode,
                'preferred_date' => $validated['preferred_date'] ?? null,
                'name'           => $validated['name'],
                'email'          => $validated['email'],
                'company'        => $validated['company'],
                'phone'          => $validated['phone'] ?? null,
                'message'        => $validated['message'] ?? null,
                'ip_address'     => $request->ip(),
            ]);
        } catch (Throwable $e) {
            Log::error('SignInRequest create failed', [
                'error' => $e->getMessage(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Unable to submit your request right now. Please try again shortly.',
            ], 500);
        }

        if ($this->ledgerGenieApi->isEnterprisePlanCode($planCode)) {
            return $this->completeEnterpriseInquiry($signInRequest, $validated, $startTrial);
        }

        $apiPayload = $this->buildSignupPayload($validated);
        $apiResult = $this->ledgerGenieApi->signup($userType, $apiPayload);
        $outcome = $this->describeApiOutcome($apiResult, $startTrial);

        $this->sendAdminNotification($signInRequest, $outcome);

        if ($apiResult->successful) {
            $checkoutUrl = $apiResult->checkoutUrl();

            if (! $this->ledgerGenieApi->isSafeRedirectUrl($checkoutUrl)) {
                Log::error('LedgerGenie returned an unsafe checkout URL', [
                    'sign_in_request_id' => $signInRequest->id,
                ]);

                return response()->json([
                    'success' => false,
                    'message' => 'Unable to redirect to checkout. Please contact support.',
                ], 500);
            }

            return response()->json([
                'success'      => true,
                'redirect_url' => $checkoutUrl,
                'message'      => 'Redirecting to secure checkout...',
            ]);
        }

        if ($apiResult->shouldReloadPlans) {
            $this->ledgerGenieApi->invalidatePlansCache($userType);
        }

        if ($apiResult->httpStatus === 409 && $apiResult->errorCode === 'active_subscription') {
            $portalUrl = $apiResult->portalUrl;

            if ($this->ledgerGenieApi->isSafeRedirectUrl($portalUrl)) {
                return response()->json([
                    'success'      => false,
                    'reason'       => 'active_subscription',
                    'redirect_url' => $portalUrl,
                    'message'      => $this->mapApiErrorMessage($apiResult),
                ], 409);
            }
        }

        $status = match (true) {
            $apiResult->httpStatus === 409 => 409,
            $apiResult->httpStatus === 429 => 429,
            in_array($apiResult->httpStatus, [502, 503], true) => 503,
            $apiResult->httpStatus === 422 => 422,
            default => 502,
        };

        $response = [
            'success' => false,
            'message' => $this->mapApiErrorMessage($apiResult),
        ];

        if ($apiResult->shouldReloadPlans) {
            $response['reload_plans'] = true;
        }

        if ($apiResult->errorField !== null) {
            $field = $this->mapApiFieldToFormField($apiResult->errorField);
            $response['errors'] = [
                $field => [$apiResult->errorMessage ?? 'Please check this field.'],
            ];
        }

        return response()->json($response, $status);
    }

    /**
     * @param  array<string, mixed>  $validated
     */
    protected function completeEnterpriseInquiry(SignInRequest $signInRequest, array $validated, bool $startTrial): JsonResponse
    {
        $apiPayload = $this->buildEnterpriseInquiryPayload($validated);
        $apiResult = $this->ledgerGenieApi->enterpriseInquiry($apiPayload);
        $outcome = array_merge($this->describeApiOutcome($apiResult, $startTrial), [
            'enterprise_inquiry' => true,
        ]);

        $this->sendAdminNotification($signInRequest, $outcome);

        if ($apiResult->successful) {
            return response()->json([
                'success' => true,
                'message' => $apiResult->successMessage() ?? 'Thank you. Our sales team will contact you shortly.',
            ]);
        }

        $status = match (true) {
            $apiResult->httpStatus === 409 => 409,
            $apiResult->httpStatus === 429 => 429,
            in_array($apiResult->httpStatus, [502, 503], true) => 503,
            $apiResult->httpStatus === 422 => 422,
            default => 502,
        };

        $response = [
            'success' => false,
            'message' => $this->mapApiErrorMessage($apiResult),
        ];

        if ($apiResult->errorField !== null) {
            $field = $this->mapApiFieldToFormField($apiResult->errorField);
            $response['errors'] = [
                $field => [$apiResult->errorMessage ?? 'Please check this field.'],
            ];
        }

        return response()->json($response, $status);
    }

    /**
     * @param  array<string, mixed>  $validated
     * @return array<string, mixed>
     */
    protected function buildEnterpriseInquiryPayload(array $validated): array
    {
        $payload = [
            'full_name'       => $validated['name'],
            'business_email'  => $validated['email'],
            'company_name'    => $validated['company'],
            'contact_number'  => $validated['phone'],
        ];

        $regionCode = RegionCodeMapper::toRegionCode($validated['region']);

        if ($regionCode !== null) {
            $payload['region_code'] = $regionCode;
        }

        if (! empty($validated['message'])) {
            $payload['message'] = $validated['message'];
        }

        return $payload;
    }

    /**
     * @param  array<string, mixed>  $validated
     * @return array<string, mixed>
     */
    protected function buildSignupPayload(array $validated): array
    {
        $payload = [
            'plan_code'       => $validated['plan'],
            'full_name'       => $validated['name'],
            'business_email'  => $validated['email'],
            'company_name'    => $validated['company'],
            'terms_accepted'  => true,
            'success_url'     => config('ledgergenie.signup_success_url'),
            'cancel_url'      => config('ledgergenie.signup_cancel_url'),
        ];

        if (! empty($validated['start_trial'])) {
            $payload['start_trial'] = true;
        }

        if (! empty($validated['preferred_date'])) {
            $payload['preferred_start_date'] = $validated['preferred_date'];
        }

        if (! empty($validated['phone'])) {
            $payload['contact_number'] = $validated['phone'];
        }

        $regionCode = RegionCodeMapper::toRegionCode($validated['region']);

        if ($regionCode !== null) {
            $payload['region_code'] = $regionCode;
        }

        return $payload;
    }

    /**
     * @return array<string, mixed>
     */
    protected function describeApiOutcome(LedgerGenieSignupResult $result, bool $startTrial): array
    {
        return [
            'trial_intent'  => $startTrial,
            'successful'    => $result->successful,
            'http_status'   => $result->httpStatus,
            'error_code'    => $result->errorCode,
            'error_message' => $result->errorMessage,
            'session_id'    => $result->sessionId(),
        ];
    }

    /**
     * @param  array<string, mixed>  $outcome
     */
    protected function sendAdminNotification(SignInRequest $signInRequest, array $outcome): void
    {
        try {
            app(OutboundMail::class)->queue(
                app(NotificationRecipientResolver::class)->admin(NotificationKey::SignIn),
                new SignInRequestNotification($signInRequest, $outcome)
            );
        } catch (Throwable $e) {
            Log::error('SignInRequestNotification mail failed', [
                'sign_in_request_id' => $signInRequest->id,
                'error'              => app(MailErrorSanitizer::class)->sanitize($e),
            ]);
        }
    }

    protected function mapApiErrorMessage(LedgerGenieSignupResult $result): string
    {
        return match ($result->errorCode) {
            'invalid_plan_for_path' => 'The selected plan does not match this account type. Please select another plan.',
            'plan_not_found' => 'That plan is no longer available. Please select another plan.',
            'trial_not_available' => 'Free trial is not available for this plan.',
            'preferred_start_date_required' => 'Please select a preferred start date.',
            'trial_not_eligible' => 'This email has already used a free trial. Please choose a paid plan to continue.',
            'active_subscription' => 'This email already has an active subscription.',
            'owner_type_mismatch' => 'This email is registered under a different account type. Please sign in to continue.',
            'email_already_exists' => 'An account with this email already exists.',
            'company_name_exists' => 'A company with this name already exists. Please use a different company name.',
            default => match ($result->httpStatus) {
                429 => 'Too many requests. Please try again shortly.',
                502, 503 => 'The service is temporarily unavailable. Please retry, and contact support if the problem persists.',
                0 => $result->errorMessage ?? 'Unable to complete signup. Please try again.',
                default => $result->errorMessage ?? 'Unable to complete signup. Please try again.',
            },
        };
    }

    protected function mapApiFieldToFormField(string $apiField): string
    {
        return match ($apiField) {
            'full_name' => 'name',
            'business_email' => 'email',
            'company_name' => 'company',
            'contact_number' => 'phone',
            'plan_code' => 'plan',
            'preferred_start_date' => 'preferred_date',
            'region_code' => 'region',
            default => $apiField,
        };
    }
}
