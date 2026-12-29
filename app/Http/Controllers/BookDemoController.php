<?php

namespace App\Http\Controllers;

use App\Enums\NotificationKey;
use App\Http\Requests\StoreBookDemoRequest;
use App\Http\Requests\StoreCalendlyBookingRequest;
use App\Services\Calendly\CalendlyCompletionToken;
use App\Mail\BookDemoRequestNotification;
use App\Models\BookDemoRequest;
use App\Services\Calendly\CalendlyBookDemoSync;
use App\Services\Calendly\CalendlyBookingException;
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

        $this->notifyAdmins($bookDemoRequest);

        return response()->json([
            'success' => true,
            'message' => 'Thank you! Your request has been submitted. Please select a convenient time below to book your demo.',
            'calendly_url' => app(\App\Services\Calendly\CalendlySettings::class)->meetingUrl(),
            'data' => [
                'id' => $bookDemoRequest->id,
                'name' => $bookDemoRequest->name,
                'user_type' => $bookDemoRequest->user_type,
                'preferred_date' => $bookDemoRequest->preferred_date ? $bookDemoRequest->preferred_date->format('Y-m-d') : null,
                'preferred_time' => $bookDemoRequest->preferred_time,
            ],
        ]);
    }

    /**
     * Issue a short-lived token used to verify browser-initiated Calendly completions.
     */
    public function calendlyToken(CalendlyCompletionToken $token): JsonResponse
    {
        return response()->json([
            'success' => true,
            'token' => $token->issue(),
        ]);
    }

    /**
     * Save a completed Calendly booking using the server-side API token.
     */
    public function storeFromCalendly(StoreCalendlyBookingRequest $request, CalendlyBookDemoSync $sync): JsonResponse
    {
        $validated = $request->validated();

        try {
            $result = $sync->import(
                $validated['event_uri'],
                $validated['invitee_uri'],
                $request->ip(),
            );
        } catch (CalendlyBookingException $exception) {
            Log::warning('Calendly booking was not saved', [
                'status' => $exception->status,
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Your demo time is reserved with Calendly. We could not save a copy of the details.',
            ], $exception->status);
        }

        if ($result['created']) {
            $this->notifyAdmins($result['lead']);
        }

        return response()->json([
            'success' => true,
            'message' => 'Your demo has been booked.',
        ]);
    }

    private function notifyAdmins(BookDemoRequest $bookDemoRequest): void
    {
        try {
            app(OutboundMail::class)->queue(
                app(NotificationRecipientResolver::class)->admin(NotificationKey::BookDemo),
                new BookDemoRequestNotification($bookDemoRequest)
            );
        } catch (Throwable $e) {
            Log::error('BookDemoRequestNotification mail failed', [
                'book_demo_request_id' => $bookDemoRequest->id,
                'error' => app(MailErrorSanitizer::class)->sanitize($e),
            ]);
        }
    }
}
