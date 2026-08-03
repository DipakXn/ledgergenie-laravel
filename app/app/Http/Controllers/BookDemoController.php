<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreBookDemoRequest;
use App\Mail\BookDemoRequestNotification;
use App\Models\BookDemoRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Throwable;

class BookDemoController extends Controller
{
    /**
     * Store a new book a demo request.
     */
    public function store(StoreBookDemoRequest $request): JsonResponse
    {
        $bookDemoRequest = BookDemoRequest::create([
            'region'         => $request->validated('region'),
            'user_type'      => $request->validated('user_type'),
            'plan'           => $request->validated('plan'),
            'preferred_date' => $request->validated('preferred_date'),
            'preferred_time' => $request->validated('preferred_time'),
            'name'           => $request->validated('name'),
            'email'          => $request->validated('email'),
            'company'        => $request->validated('company'),
            'phone'          => $request->validated('phone'),
            'message'        => $request->validated('message'),
            'ip_address'     => $request->ip(),
        ]);

        // Send admin notification — wrapped in try/catch so mail failure
        // never disrupts the visitor's successful form submission.
        try {
            Mail::to(config('mail.admin_address', config('mail.from.address')))
                ->send(new BookDemoRequestNotification($bookDemoRequest));
        } catch (Throwable $e) {
            Log::error('BookDemoRequestNotification mail failed', [
                'book_demo_request_id' => $bookDemoRequest->id,
                'error'                => $e->getMessage(),
            ]);
        }

        return response()->json([
            'success' => true,
            'message' => 'Your demo request has been scheduled successfully! We look forward to demonstrating how we can help you.',
            'data'    => [
                'id'             => $bookDemoRequest->id,
                'name'           => $bookDemoRequest->name,
                'user_type'      => $bookDemoRequest->user_type,
                'plan'           => $bookDemoRequest->plan,
                'preferred_date' => $bookDemoRequest->preferred_date ? $bookDemoRequest->preferred_date->format('Y-m-d') : null,
                'preferred_time' => $bookDemoRequest->preferred_time,
            ]
        ]);
    }
}
