<?php

namespace App\Http\Requests;

use App\Rules\Recaptcha;
use App\Rules\ValidE164Phone;
use Illuminate\Foundation\Http\FormRequest;

class StoreEnterpriseSalesRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'website' => $this->input('website', ''),
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'website' => ['prohibited'],
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', app()->environment('testing') ? 'email:rfc' : 'email:rfc,dns', 'max:255'],
            'company' => ['required', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:32', new ValidE164Phone],
            'message' => ['required', 'string', 'min:10', 'max:5000'],
            'consent' => ['accepted'],
            'g-recaptcha-response' => ['required', new Recaptcha],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'website.prohibited' => 'Unable to process this request.',
            'name.required' => 'Please enter your full name.',
            'email.required' => 'Please enter your email address.',
            'email.email' => 'Please enter a valid email address.',
            'company.required' => 'Please enter your company name.',
            'message.required' => 'Please describe your Enterprise requirements.',
            'message.min' => 'Your message should be at least 10 characters.',
            'consent.accepted' => 'You must agree to the Terms & Conditions and Privacy Policy.',
            'g-recaptcha-response.required' => 'Please complete the reCAPTCHA verification to continue.',
        ];
    }
}
