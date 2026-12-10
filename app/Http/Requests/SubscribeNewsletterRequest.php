<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SubscribeNewsletterRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $merge = [
            'website' => $this->input('website', ''),
        ];

        if ($this->has('email')) {
            $merge['email'] = strtolower(trim((string) $this->input('email')));
        }

        $this->merge($merge);
    }

    /**
     * @return array<string, list<string>>
     */
    public function rules(): array
    {
        return [
            'website' => ['prohibited'],
            'email' => ['required', 'email:rfc', 'max:255'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'website.prohibited' => 'Unable to process this request.',
            'email.required' => 'Please enter your email address.',
            'email.email' => 'Please enter a valid email address.',
        ];
    }

    protected function getRedirectUrl(): string
    {
        $previous = url()->previous();

        if (! str_starts_with($previous, url('/'))) {
            $previous = route('blogs.index');
        }

        $base = explode('#', $previous, 2)[0];

        return $base.'#blog-newsletter';
    }
}
