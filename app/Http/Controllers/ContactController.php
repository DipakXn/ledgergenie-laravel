<?php

namespace App\Http\Controllers;

use App\Http\Requests\ContactFormRequest;
use App\Models\ContactLead;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ContactController extends Controller
{
    public function index(): View
    {
        $page = \App\Models\Page::published()
            ->where('slug', 'contact-us')
            ->first();

        return view('pages.contact', compact('page'));
    }

    public function store(ContactFormRequest $request): RedirectResponse
    {
        ContactLead::create([
            'name'        => $request->validated('name'),
            'email'       => $request->validated('email'),
            'company'     => $request->validated('company'),
            'phone'       => $request->validated('phone'),
            'message'     => $request->validated('message'),
            'source_page' => 'contact',
            'ip_address'  => $request->ip(),
        ]);

        return redirect()->route('contact')
            ->with('success', 'Thank you for your message! We\'ll get back to you within 24 hours.');
    }
}
