<?php

namespace App\Http\Requests;

use App\Services\Calendly\CalendlyCompletionToken;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;

class StoreCalendlyBookingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, list<string>>
     */
    public function rules(): array
    {
        return [
            'event_uri' => ['required', 'string', 'max:255'],
            'invitee_uri' => ['required', 'string', 'max:255'],
            'completion_token' => ['required', 'string', 'max:2048'],
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator): void {
            if ($validator->errors()->isNotEmpty()) {
                return;
            }

            $token = app(CalendlyCompletionToken::class);

            if (! $token->verify($this->input('completion_token'))) {
                $validator->errors()->add(
                    'completion_token',
                    'This scheduling request could not be verified. Please open the demo scheduler again and retry.'
                );
            }
        });
    }
}