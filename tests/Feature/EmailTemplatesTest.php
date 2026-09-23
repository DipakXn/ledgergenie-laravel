<?php

namespace Tests\Feature;

use App\Mail\BookDemoRequestNotification;
use App\Mail\ContactLeadNotification;
use App\Mail\EnterpriseSalesRequestNotification;
use App\Mail\SignInRequestNotification;
use App\Models\BookDemoRequest;
use App\Models\ContactLead;
use App\Models\SignInRequest;
use Tests\TestCase;

class EmailTemplatesTest extends TestCase
{
    public function test_contact_lead_email_renders_properly(): void
    {
        $lead = new ContactLead([
            'name' => 'John Doe',
            'email' => 'john.doe.verylongemailaddress@subdomain.example.com',
            'company' => 'Acme Corporation International',
            'phone' => '000-000-0000',
            'message' => 'Hello, I would like to learn more about LedgerGenie for enterprise integration.',
            'source_page' => 'contact',
            'ip_address' => '127.0.0.1',
        ]);
        $lead->id = 101;
        $lead->created_at = now();

        $mailable = new ContactLeadNotification($lead);
        $renderedHtml = $mailable->render();

        $this->assertStringContainsString('New Contact Form Submission', $renderedHtml);
        $this->assertStringContainsString('John Doe', $renderedHtml);
        $this->assertStringContainsString('john.doe.verylongemailaddress@subdomain.example.com', $renderedHtml);
        $this->assertStringContainsString('word-break: break-word;', $renderedHtml);
        $this->assertStringContainsString('role="presentation"', $renderedHtml);
    }

    public function test_book_demo_request_email_renders_properly(): void
    {
        $request = new BookDemoRequest([
            'region' => 'United States / Canada',
            'user_type' => 'Accounting Firm / CPA',
            'plan' => 'Pro Plan',
            'preferred_date' => now()->addDays(2),
            'preferred_time' => '10:00 AM - 11:00 AM EST',
            'name' => 'Jane Smith',
            'email' => 'jane.smith.accounting@firmdomain.co.uk',
            'company' => 'Smith & Associates CPAs',
            'phone' => '000-000-0000',
            'message' => 'Interested in firm management features.',
            'ip_address' => '192.168.1.1',
        ]);
        $request->id = 202;
        $request->created_at = now();

        $mailable = new BookDemoRequestNotification($request);
        $renderedHtml = $mailable->render();

        $this->assertStringContainsString('Schedule Your Demo Lead', $renderedHtml);
        $this->assertStringContainsString('Selected Plan', $renderedHtml);
        $this->assertStringContainsString('Pro Plan', $renderedHtml);
        $this->assertStringContainsString('Jane Smith', $renderedHtml);
        $this->assertStringContainsString('jane.smith.accounting@firmdomain.co.uk', $renderedHtml);
        $this->assertStringContainsString('word-break: break-word;', $renderedHtml);
        $this->assertStringContainsString('role="presentation"', $renderedHtml);
    }

    public function test_sign_in_request_email_renders_properly(): void
    {
        $request = new SignInRequest([
            'region' => 'United Kingdom / Europe',
            'user_type' => 'Small / Medium Business',
            'plan' => 'Enterprise Plan',
            'name' => 'Alex Johnson',
            'email' => 'alex.johnson.customercare@enterprisesolutions.global',
            'company' => 'Global Logistics Tech Ltd',
            'phone' => '+44 20 7946 0912',
            'message' => 'Please provide trial access for 5 users.',
            'ip_address' => '10.0.0.1',
        ]);
        $request->id = 303;
        $request->created_at = now();

        $mailable = new SignInRequestNotification($request);
        $renderedHtml = $mailable->render();

        $this->assertStringContainsString('Sign In / Onboarding Lead', $renderedHtml);
        $this->assertStringContainsString('Alex Johnson', $renderedHtml);
        $this->assertStringContainsString('alex.johnson.customercare@enterprisesolutions.global', $renderedHtml);
        $this->assertStringNotContainsString('Preferred Date', $renderedHtml);
        $this->assertStringContainsString('word-break: break-word;', $renderedHtml);
        $this->assertStringContainsString('role="presentation"', $renderedHtml);
    }

    public function test_enterprise_sales_email_renders_properly(): void
    {
        $request = new SignInRequest([
            'user_type' => 'Business',
            'plan' => 'biz_enterprise',
            'name' => 'Morgan Lee',
            'email' => 'morgan.lee@enterpriseclient.com',
            'company' => 'Enterprise Client LLC',
            'phone' => '+1 415 555 0199',
            'message' => 'Need Enterprise onboarding for 40 users with custom integrations.',
            'ip_address' => '10.0.0.2',
        ]);
        $request->id = 404;
        $request->created_at = now();

        $mailable = new EnterpriseSalesRequestNotification($request);
        $renderedHtml = $mailable->render();

        $this->assertStringContainsString('Enterprise Sales Inquiry', $renderedHtml);
        $this->assertStringContainsString('Manual Enterprise Onboarding', $renderedHtml);
        $this->assertStringContainsString('not a checkout request', $renderedHtml);
        $this->assertStringContainsString('Enterprise (biz_enterprise)', $renderedHtml);
        $this->assertStringContainsString('Morgan Lee', $renderedHtml);
        $this->assertStringContainsString('Need Enterprise onboarding for 40 users with custom integrations.', $renderedHtml);
    }
}
