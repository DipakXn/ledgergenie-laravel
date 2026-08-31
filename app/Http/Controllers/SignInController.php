<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreSignInRequest;
use App\Mail\SignInRequestNotification;
use App\Models\SignInRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Throwable;

class SignInController extends Controller
{
    /**
     * Store a new sign in / onboarding request.
     */
    public function store(StoreSignInRequest $request): JsonResponse
    {
        try {
            $signInRequest = SignInRequest::create([
                'region'     => $request->validated('region'),
                'user_type'  => $request->validated('user_type'),
                'plan'       => $request->validated('plan'),
                'name'       => $request->validated('name'),
                'email'      => $request->validated('email'),
                'company'    => $request->validated('company'),
                'phone'      => $request->validated('phone'),
                'message'    => $request->validated('message'),
                'ip_address' => $request->ip(),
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

        // Send admin notification — wrapped in try/catch so mail failure
        // never disrupts the visitor's successful form submission.
        try {
            Mail::to(config('mail.admin_address', config('mail.from.address')))
                ->send(new SignInRequestNotification($signInRequest));
        } catch (Throwable $e) {
            Log::error('SignInRequestNotification mail failed', [
                'sign_in_request_id' => $signInRequest->id,
                'error'              => $e->getMessage(),
            ]);
        }

        return response()->json([
            'success' => true,
            'message' => 'Your onboarding request has been submitted successfully! We will contact you shortly.',
            'data'    => [
                'id'        => $signInRequest->id,
                'name'      => $signInRequest->name,
                'user_type' => $signInRequest->user_type,
                'plan'      => $signInRequest->plan,
            ]
        ]);
    }
}
