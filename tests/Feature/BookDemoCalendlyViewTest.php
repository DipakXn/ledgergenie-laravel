<?php

namespace Tests\Feature;

use App\Mail\BookDemoRequestNotification;
use App\Models\BookDemoRequest;
use App\Services\Calendly\CalendlySettings;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class BookDemoCalendlyViewTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        $this->withViewErrors([]);
    }

    public function test_book_demo_popup_shows_calendly_immediately(): void
    {
        $this->createSettingsTable();
        $settings = app(CalendlySettings::class);
        $settings->storeMeetingUrl('https://calendly.com/officemailit01/30min');
        $settings->storeApiToken('calendly-token-must-not-appear');

        $html = (string) $this->blade('<x-layout.book-demo-modal />');

        $this->assertStringContainsString('https:\\/\\/calendly.com\\/officemailit01\\/30min', $html);
        $this->assertStringContainsString('x-ref="calendlyEmbed"', $html);
        $this->assertStringContainsString('height:700px', $html);
        $this->assertStringContainsString('max-w-[35rem]', $html);
        $this->assertStringNotContainsString('id="book_demo_region"', $html);
        $this->assertStringNotContainsString('id="book_demo_name"', $html);
        $this->assertStringNotContainsString('id="book_demo_plan"', $html);
        $this->assertStringNotContainsString('Select Plan', $html);
        $this->assertStringNotContainsString('book-demo-recaptcha-container', $html);
        $this->assertStringNotContainsString("x-show=\"step === 'success'\"", $html);
        $this->assertStringNotContainsString('<script src="https://assets.calendly.com/assets/external/widget.js"', $html);

        preg_match('/init\(\) \{([\s\S]*?)\n        \},/', $html, $init);
        $this->assertArrayHasKey(1, $init);
        $this->assertStringContainsString('this.bindBookingListener()', $init[1]);

        preg_match('/openModal\(\) \{([\s\S]*?)\n        \},/', $html, $openModal);
        $this->assertArrayHasKey(1, $openModal);
        $this->assertStringContainsString('this.mountCalendly()', $openModal[1]);
        $this->assertStringContainsString('this.fetchCompletionToken()', $openModal[1]);
        $this->assertStringContainsString('calendly.event_scheduled', $html);
        $this->assertStringContainsString('book-demo\\/calendly', $html);
        $this->assertStringContainsString('book-demo\\/calendly-token', $html);
        $this->assertStringContainsString('invitee_uri: inviteeUri', $html);
        $this->assertStringContainsString('event_uri: eventUri', $html);
        $this->assertStringContainsString('completion_token:', $html);
        $this->assertStringContainsString('fetchCompletionToken()', $html);
        $this->assertStringNotContainsString('calendly-token-must-not-appear', $html);
        $this->assertStringNotContainsString('CALENDLY_API_TOKEN', $html);
    }

    public function test_book_demo_popup_without_a_meeting_url_stays_usable(): void
    {
        $html = (string) $this->blade('<x-layout.book-demo-modal />');

        $this->assertStringContainsString('calendlyUrl: null', $html);
        $this->assertStringContainsString('Scheduling is temporarily unavailable. Please try again later.', $html);
        $this->assertStringNotContainsString('officemailit01', $html);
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

    protected function tearDown(): void
    {
        $connection = (string) config('database.default');
        $driver = (string) config("database.connections.{$connection}.driver");
        $database = (string) config("database.connections.{$connection}.database");

        if ($driver === 'sqlite' && $database === ':memory:') {
            Schema::dropIfExists('website_settings');
        }

        parent::tearDown();
    }

    private function createSettingsTable(): void
    {
        $connection = (string) config('database.default');
        $driver = (string) config("database.connections.{$connection}.driver");
        $database = (string) config("database.connections.{$connection}.database");

        if ($driver !== 'sqlite' || $database !== ':memory:') {
            $this->fail('Refusing to create a test table outside sqlite :memory:.');
        }

        Schema::create('website_settings', function (Blueprint $table) {
            $table->id();
            $table->string('key', 100)->unique();
            $table->text('value')->nullable();
            $table->string('group', 50)->default('general');
            $table->timestamps();
        });
    }
}
