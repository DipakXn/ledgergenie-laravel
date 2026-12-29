<?php

namespace App\Http\Requests;

use App\Rules\Recaptcha;
use App\Rules\ValidE164Phone;
use App\Rules\ValidLedgerGeniePlanCode;
use App\Services\LedgerGenie\LedgerGenieApiService;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

class StoreSignInRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'start_trial' => filter_var($this->input('start_trial', false), FILTER_VALIDATE_BOOLEAN),
            'website' => $this->input('website', ''),
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $rules = [
            'website' => ['prohibited'],
            'region' => ['required', 'string', 'max:100'],
            'user_type' => ['required', 'string', 'in:CPA,Business'],
            'plan' => ['required', 'string', 'max:64', app(ValidLedgerGeniePlanCode::class)],
            'start_trial' => ['boolean'],
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', app()->environment('testing') ? 'email:rfc' : 'email:rfc,dns', 'max:255'],
            'phone' => ['nullable', 'string', 'max:32', new ValidE164Phone],
            'company' => ['required', 'string', 'max:255'],
            'consent' => ['accepted'],
            'g-recaptcha-response' => ['required', new Recaptcha],
            'source_page' => ['nullable', 'string', 'max:255'],
            'message' => ['nullable', 'string', 'max:5000'],
        ];

        if ($this->boolean('start_trial') && $this->input('user_type') === 'Business') {
            $rules['preferred_date'] = ['required', 'date_format:Y-m-d'];
        } else {
            $rules['preferred_date'] = ['nullable', 'date_format:Y-m-d'];
        }

        return $rules;
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator): void {
            $userType = (string) $this->input('user_type', '');
            $planCode = (string) $this->input('plan', '');
            $enterprisePlan = config('ledgergenie.enterprise_plan_code', 'biz_enterprise');

            if ($planCode === $enterprisePlan) {
                if ($userType !== 'Business') {
                    $validator->errors()->add(
                        'plan',
                        'The Enterprise plan is only available for Business accounts.'
                    );
                }

                if ($this->boolean('start_trial')) {
                    $validator->errors()->add(
                        'start_trial',
                        'Free trial is not available for the Enterprise plan.'
                    );
                }

                if (blank($this->input('phone'))) {
                    $validator->errors()->add(
                        'phone',
                        'Please enter your contact number.'
                    );
                }
            }

            if (! $this->boolean('start_trial')) {
                return;
            }

            if ($userType === '' || $planCode === '') {
                return;
            }

            $api = app(LedgerGenieApiService::class);

            $expectedPlan = match ($userType) {
                'CPA' => config('ledgergenie.trial_plan_codes.cpa'),
                'Business' => config('ledgergenie.trial_plan_codes.business'),
                default => null,
            };

            if ($expectedPlan !== null && $planCode !== $expectedPlan) {
                $validator->errors()->add(
                    'plan',
                    'The selected plan does not match this free trial account type.'
                );
            }

            if (! $api->isTrialEligiblePlan($userType, $planCode)) {
                $validator->errors()->add(
                    'start_trial',
                    'A free trial is only available for the CPA Monthly or Business Starter plan.'
                );
            }

            if ($userType === 'CPA' && $this->filled('preferred_date')) {
                $validator->errors()->add(
                    'preferred_date',
                    'Preferred start date is not required for CPA free trials.'
                );
            }
        });
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'website.prohibited' => 'Unable to process this request.',
            'region.required' => 'Please select your region/country.',
            'user_type.required' => 'Please select your user type.',
            'user_type.in' => 'Please select a valid user type.',
            'plan.required' => 'Please select a plan.',
            'name.required' => 'Please enter your full name.',
            'email.required' => 'Please enter your email address.',
            'email.email' => 'Please enter a valid email address.',
            'phone.max' => 'Please enter a valid contact number.',
            'company.required' => 'Please enter your company name.',
            'consent.accepted' => 'You must agree to the Terms & Conditions and Privacy Policy.',
            'g-recaptcha-response.required' => 'Please complete the reCAPTCHA verification to continue.',
            'preferred_date.required' => 'Please select a preferred start date for your trial.',
            'preferred_date.date_format' => 'Please enter a valid preferred start date.',
        ];
    }
}
