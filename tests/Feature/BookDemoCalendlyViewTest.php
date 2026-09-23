<?php

namespace Tests\Feature;

use App\Mail\BookDemoRequestNotification;
use App\Models\BookDemoRequest;
use Tests\TestCase;

class BookDemoCalendlyViewTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        $this->withViewErrors([]);
    }

    public function test_calendly_is_embedded_only_after_a_successful_submission(): void
    {
        $html = (string) $this->blade('<x-layout.book-demo-modal />');

        $this->assertStringContainsString(
            'Thank you! Your request has been submitted. Please select a convenient time below to book your demo.',
            $html
        );
        $this->assertStringContainsString('https:\\/\\/calendly.com\\/officemailit01\\/30min', $html);
        $this->assertStringContainsString('x-ref="calendlyEmbed"', $html);
        $this->assertStringNotContainsString('id="book_demo_plan"', $html);
        $this->assertStringNotContainsString('Select Plan', $html);
        $this->assertStringNotContainsString('<script src="https://assets.calendly.com/assets/external/widget.js"', $html);
        $this->assertStringNotContainsString('widget.css" rel="stylesheet"', $html);

        $successAt = strpos($html, "x-show=\"step === 'success'\"");
        $embedAt = strpos($html, 'x-ref="calendlyEmbed"');
        $this->assertNotFalse($successAt);
        $this->assertNotFalse($embedAt);
        $this->assertGreaterThan($successAt, $embedAt);

        preg_match('/openModal\(\) \{([\s\S]*?)\n        \},/', $html, $openModal);
        $this->assertArrayHasKey(1, $openModal);
        $this->assertStringNotContainsString('mountCalendly', $openModal[1]);
        $this->assertStringNotContainsString('loadCalendlyAssets', $openModal[1]);
        $this->assertStringNotContainsString('calendly.com', $openModal[1]);

        $this->assertSame(1, preg_match_all('/this\.mountCalendly\(\)/', $html));
        $this->assertMatchesRegularExpression(
            '/if \(response\.ok && data\.success\) \{[\s\S]*?this\.\$nextTick\(\(\) => this\.mountCalendly\(\)\);/',
            $html
        );
        $this->assertDoesNotMatchRegularExpression(
            '/response\.status === 422[\s\S]{0,400}mountCalendly/',
            $html
        );
    }

    public function test_sign_in_select_plan_field_is_unchanged(): void
    {
        $html = (string) $this->blade('<x-layout.sign-in-modal />');

        $this->assertStringContainsString('id="modal_plan"', $html);
        $this->assertStringContainsString('Select Plan', $html);
        $this->assertStringNotContainsString('calendly.com', $html);
    }

    public function test_demo_notification_keeps_a_saved_plan_and_omits_a_blank_plan(): void
    {
        $withPlan = new BookDemoRequest([
            'region' => 'United States',
            'user_type' => 'CPA',
            'plan' => 'Pro Plan',
            'preferred_date' => now()->addDay(),
            'preferred_time' => '10:00 AM - 10:30 AM',
            'name' => 'Jane Smith',
            'email' => 'jane.smith@example.com',
            'company' => 'Smith CPA',
            'message' => 'Historical lead',
        ]);
        $withPlan->id = 202;
        $withPlan->created_at = now();

        $withPlanHtml = (new BookDemoRequestNotification($withPlan))->render();
        $this->assertStringContainsString('Selected Plan', $withPlanHtml);
        $this->assertStringContainsString('Pro Plan', $withPlanHtml);
        $this->assertStringContainsString('Jane Smith', $withPlanHtml);

        $withoutPlan = new BookDemoRequest([
            'region' => 'United States',
            'user_type' => 'Business',
            'plan' => '',
            'preferred_date' => now()->addDay(),
            'preferred_time' => '11:00 AM - 11:30 AM',
            'name' => 'Jordan Demo',
            'email' => 'jordan.demo@example.com',
            'message' => 'New lead',
        ]);
        $withoutPlan->id = 303;
        $withoutPlan->created_at = now();

        $withoutPlanHtml = (new BookDemoRequestNotification($withoutPlan))->render();
        $this->assertStringNotContainsString('Selected Plan', $withoutPlanHtml);
        $this->assertStringContainsString('Jordan Demo', $withoutPlanHtml);
        $this->assertStringContainsString('Business', $withoutPlanHtml);
    }
}
