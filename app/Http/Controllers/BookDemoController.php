<?php

namespace App\Http\Controllers;

use App\Enums\NotificationKey;
use App\Http\Requests\StoreBookDemoRequest;
use App\Mail\BookDemoRequestNotification;
use App\Models\BookDemoRequest;
use App\Services\Mail\MailErrorSanitizer;
use App\Services\Mail\NotificationRecipientResolver;
use App\Services\Mail\OutboundMail;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Log;
use Throwable;

class BookDemoController extends Controller
{
    /**
     * Store a new book a demo request.
     */
    public function store(StoreBookDemoRequest $request): JsonResponse
    {
        $bookDemoRequest = BookDemoRequest::create([
            'region' => $request->validated('region'),
            'user_type' => $request->validated('user_type'),
            // Plan is no longer collected. The column stays so existing admin
            // records keep their saved plan values.
            'plan' => '',
            'preferred_date' => $request->validated('preferred_date'),
            'preferred_time' => $request->validated('preferred_time'),
            'name' => $request->validated('name'),
            'email' => $request->validated('email'),
            'company' => $request->validated('company'),
            'phone' => $request->validated('phone'),
            'message' => $request->validated('message'),
            'ip_address' => $request->ip(),
        ]);

        // Send admin notification — wrapped in try/catch so mail failure
        // never disrupts the visitor's successful form submission.
        try {
            app(OutboundMail::class)->send(
                app(NotificationRecipientResolver::class)->admin(NotificationKey::BookDemo),
                new BookDemoRequestNotification($bookDemoRequest)
            );
        } catch (Throwable $e) {
            Log::error('BookDemoRequestNotification mail failed', [
                'book_demo_request_id' => $bookDemoRequest->id,
                'error' => app(MailErrorSanitizer::class)->sanitize($e),
            ]);
        }

        return response()->json([
            'success' => true,
            'message' => 'Thank you! Your request has been submitted. Please select a convenient time below to book your demo.',
            'calendly_url' => config('services.calendly.book_demo_url'),
            'data' => [
                'id' => $bookDemoRequest->id,
                'name' => $bookDemoRequest->name,
                'user_type' => $bookDemoRequest->user_type,
                'preferred_date' => $bookDemoRequest->preferred_date ? $bookDemoRequest->preferred_date->format('Y-m-d') : null,
                'preferred_time' => $bookDemoRequest->preferred_time,
            ],
        ]);
    }
}
