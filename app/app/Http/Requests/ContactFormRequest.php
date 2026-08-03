<?php

namespace App\Http\Requests;

use App\Rules\Recaptcha;
use App\Rules\ValidE164Phone;
use Illuminate\Foundation\Http\FormRequest;

class ContactFormRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name'                 => ['required', 'string', 'max:100'],
            'email'                => ['required', 'email:rfc,dns', 'max:150'],
            'company'              => ['nullable', 'string', 'max:150'],
            'phone'                => ['nullable', new ValidE164Phone],
            'message'              => ['required', 'string', 'min:10', 'max:5000'],
            'consent'              => ['accepted'],
            'g-recaptcha-response' => ['required', new Recaptcha],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required'                  => 'Please enter your full name.',
            'email.required'                 => 'Please enter your email address.',
            'email.email'                    => 'Please enter a valid email address.',
            'message.required'               => 'Please enter a message.',
            'message.min'                    => 'Your message should be at least 10 characters.',
            'consent.accepted'               => 'You must agree to the Terms & Conditions and Privacy Policy to continue.',
            'g-recaptcha-response.required'  => 'Please complete the reCAPTCHA verification to continue.',
        ];
    }
}
