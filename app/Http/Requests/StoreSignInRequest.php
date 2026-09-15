<?php

namespace App\Http\Requests;

use App\Rules\Recaptcha;
use App\Rules\ValidE164Phone;
use App\Rules\ValidLedgerGeniePlanCode;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

class StoreSignInRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'region'               => ['required', 'string', 'max:100'],
            'user_type'            => ['required', 'string', 'in:CPA,Business'],
            'plan'                 => ['required', 'string', 'max:150', new ValidLedgerGeniePlanCode],
            'start_trial'          => ['required', 'boolean'],
            'preferred_date'       => ['nullable', 'date', 'date_format:Y-m-d'],
            'name'                 => ['required', 'string', 'max:100'],
            'email'                => ['required', 'email:rfc,dns', 'max:150'],
            'company'              => ['required', 'string', 'max:150'],
            'phone'                => ['nullable', new ValidE164Phone],
            'message'              => ['nullable', 'string', 'max:5000'],
            'consent'              => ['accepted'],
            'g-recaptcha-response' => ['required', new Recaptcha],
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator): void {
            if ($validator->errors()->isNotEmpty()) {
                return;
            }

            $startTrial = filter_var($this->input('start_trial'), FILTER_VALIDATE_BOOLEAN, FILTER_NULL_ON_FAILURE);

            if ($startTrial === null) {
                $validator->errors()->add('start_trial', 'Please start signup from a plan or trial button.');

                return;
            }

            if ($startTrial) {
                $planCode = (string) $this->input('plan');
                $userType = (string) $this->input('user_type');
                $trialPlans = config('ledgergenie.trial_plan_codes', []);

                $expectedPlan = $userType === 'Business'
                    ? ($trialPlans['business'] ?? 'biz_starter')
                    : ($trialPlans['cpa'] ?? 'cpa_monthly');

                if ($planCode !== $expectedPlan) {
                    $validator->errors()->add('plan', 'The selected plan is not eligible for a free trial signup.');
                }

                if ($userType === 'Business' && blank($this->input('preferred_date'))) {
                    $validator->errors()->add('preferred_date', 'Please select a preferred start date.');
                }
            }
        });
    }

    protected function prepareForValidation(): void
    {
        if ($this->has('start_trial')) {
            $this->merge([
                'start_trial' => filter_var($this->input('start_trial'), FILTER_VALIDATE_BOOLEAN, FILTER_NULL_ON_FAILURE),
            ]);
        }
    }

    public function messages(): array
    {
        return [
            'region.required'                => 'Please select your region/country.',
            'user_type.required'             => 'Please select your user type.',
            'user_type.in'                   => 'Please select a valid user type.',
            'plan.required'                  => 'Please select a plan.',
            'start_trial.required'           => 'Please start signup from a plan or trial button.',
            'name.required'                  => 'Please enter your full name.',
            'email.required'                 => 'Please enter your email address.',
            'email.email'                    => 'Please enter a valid email address.',
            'company.required'               => 'Please enter your company name.',
            'preferred_date.required'        => 'Please select a preferred start date.',
            'preferred_date.date_format'     => 'Please enter a valid preferred start date.',
            'consent.accepted'               => 'You must agree to the Terms & Conditions and Privacy Policy.',
            'g-recaptcha-response.required'  => 'Please complete the reCAPTCHA verification to continue.',
        ];
    }
}
