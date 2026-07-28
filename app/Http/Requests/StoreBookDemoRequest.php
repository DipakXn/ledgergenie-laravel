<?php

namespace App\Http\Requests;

use App\Rules\Recaptcha;
use App\Rules\ValidE164Phone;
use Illuminate\Foundation\Http\FormRequest;

class StoreBookDemoRequest extends FormRequest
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
            'plan'                 => ['required', 'string', 'max:150'],
            'preferred_date'       => ['required', 'date', 'after_or_equal:today'],
            'preferred_time'       => ['required', 'string', 'max:50'],
            'name'                 => ['required', 'string', 'max:100'],
            'email'                => ['required', 'email:rfc,dns', 'max:150'],
            'company'              => ['nullable', 'string', 'max:150'],
            'phone'                => ['nullable', new ValidE164Phone],
            'message'              => ['nullable', 'string', 'max:5000'],
            'consent'              => ['accepted'],
            'g-recaptcha-response' => ['required', new Recaptcha],
        ];
    }

    public function messages(): array
    {
        return [
            'region.required'                => 'Please select your region/country.',
            'user_type.required'             => 'Please select your user type.',
            'user_type.in'                   => 'Please select a valid user type.',
            'plan.required'                  => 'Please select a plan.',
            'preferred_date.required'        => 'Please select a preferred date.',
            'preferred_date.after_or_equal'  => 'Preferred date must be today or a future date.',
            'preferred_time.required'        => 'Please select your preferred time slot.',
            'name.required'                  => 'Please enter your full name.',
            'email.required'                 => 'Please enter your email address.',
            'email.email'                    => 'Please enter a valid email address.',
            'consent.accepted'               => 'You must agree to the Terms & Conditions and Privacy Policy.',
            'g-recaptcha-response.required'  => 'Please complete the reCAPTCHA verification to continue.',
        ];
    }
}
