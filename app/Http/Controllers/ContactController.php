<?php

namespace App\Http\Controllers;

use App\Models\Page;
use App\Support\PageTemplates;
use Throwable;
use App\Enums\NotificationKey;
use App\Http\Requests\ContactFormRequest;
use App\Mail\ContactLeadNotification;
use App\Models\ContactLead;
use App\Services\Mail\MailErrorSanitizer;
use App\Services\Mail\NotificationRecipientResolver;
use App\Services\Mail\OutboundMail;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Log;
use Illuminate\View\View;

class ContactController extends Controller
{
    public function index(): View
    {
        $page = Page::published()
            ->with('media')
            ->where('slug', 'contact-us')
            ->first();

        if ($page) {
            return PageTemplates::render($page);
        }

        return view('pages.contact', compact('page'));
    }

    public function store(ContactFormRequest $request): RedirectResponse
    {
        $lead = ContactLead::create([
            'name'        => $request->validated('name'),
            'email'       => $request->validated('email'),
            'company'     => $request->validated('company'),
            'phone'       => $request->validated('phone'),
            'message'     => $request->validated('message'),
            'source_page' => 'contact',
            'ip_address'  => $request->ip(),
        ]);

        // Send admin notification — wrapped in try/catch so a mail failure
        // never disrupts the visitor's successful form submission.
        try {
            app(OutboundMail::class)->queue(
                app(NotificationRecipientResolver::class)->admin(NotificationKey::Contact),
                new ContactLeadNotification($lead)
            );
        } catch (Throwable $e) {
            Log::error('ContactLeadNotification mail failed', [
                'lead_id' => $lead->id,
                'error'   => app(MailErrorSanitizer::class)->sanitize($e),
            ]);
        }

        return redirect()->back()
            ->withFragment('contact-lead-section')
            ->with('success', 'Thank you for your message! We\'ll get back to you within 24 hours.');
    }
}
