<?php

namespace Tests\Feature;

use App\Filament\Resources\BookDemoRequestResource;
use App\Mail\BookDemoRequestNotification;
use App\Models\BookDemoRequest;
use App\Services\Calendly\CalendlySettings;
use App\Services\Mail\OutboundMail;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use RuntimeException;
use Tests\TestCase;

/**
 * Book a Demo persistence checks.
 *
 * RefreshDatabase runs only against the isolated sqlite :memory: connection
 * forced by phpunit.xml. IsolatedDatabaseGuard aborts if that connection
 * is not the test database.
 */
class BookDemoSubmissionTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Mail::fake();
        Http::preventStrayRequests();

        config([
            'mail.admin_address' => 'admin@example.com',
        ]);

        app(CalendlySettings::class)->storeMeetingUrl('https://calendly.com/officemailit01/30min');
    }

    /**
     * @param  array<string, mixed>  $overrides
     * @return array<string, mixed>
     */
    protected function validPayload(array $overrides = []): array
    {
        return array_merge([
            'region' => 'United States',
            'user_type' => 'CPA',
            'preferred_date' => now()->addDay()->toDateString(),
            'preferred_time' => '10:00 AM - 10:30 AM',
            'name' => 'Jordan Demo',
            'email' => 'jordan.demo@example.com',
            'company' => 'Acme Books',
            'phone' => '+14155552671',
            'message' => 'Please walk through reconciliation.',
            'consent' => '1',
            'g-recaptcha-response' => 'dev-bypassed-token',
        ], $overrides);
    }

    public function test_successful_submission_saves_the_lead_and_returns_calendly_after_save(): void
    {
        $response = $this->postJson(route('book-demo.store'), $this->validPayload());

        $response->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('message', 'Thank you! Your request has been submitted. Please select a convenient time below to book your demo.')
            ->assertJsonPath('calendly_url', 'https://calendly.com/officemailit01/30min')
            ->assertJsonPath('data.name', 'Jordan Demo')
            ->assertJsonPath('data.user_type', 'CPA')
            ->assertJsonMissingPath('data.plan');

        $lead = BookDemoRequest::query()->where('name', 'Jordan Demo')->first();

        $this->assertNotNull($lead);
        $this->assertSame($lead->id, $response->json('data.id'));
        $this->assertSame('jordan.demo@example.com', $lead->email);
        $this->assertSame('United States', $lead->region);
        $this->assertSame('CPA', $lead->user_type);
        $this->assertSame('', $lead->plan);
        $this->assertSame('Acme Books', $lead->company);
        $this->assertSame('+14155552671', $lead->phone);
        $this->assertSame('Please walk through reconciliation.', $lead->message);
        $this->assertSame('10:00 AM - 10:30 AM', $lead->preferred_time);
        $this->assertSame(now()->addDay()->toDateString(), $lead->preferred_date->toDateString());
        $this->assertFalse($lead->is_read);

        Mail::assertSent(BookDemoRequestNotification::class, function (BookDemoRequestNotification $mail) use ($lead) {
            return $mail->bookDemoRequest->is($lead)
                && $mail->bookDemoRequest->plan === ''
                && $mail->hasTo('admin@example.com');
        });
    }

    public function test_select_plan_is_not_required_and_is_not_stored(): void
    {
        $response = $this->postJson(route('book-demo.store'), $this->validPayload([
            'plan' => 'CPA Partner Monthly – $15 / client / month',
        ]));

        $response->assertOk()
            ->assertJsonMissingValidationErrors(['plan']);

        $lead = BookDemoRequest::query()->where('name', 'Jordan Demo')->first();

        $this->assertNotNull($lead);
        $this->assertSame('', $lead->plan);
    }

    public function test_existing_validation_still_rejects_invalid_book_demo_data(): void
    {
        $response = $this->postJson(route('book-demo.store'), $this->validPayload([
            'region' => '',
            'user_type' => 'Other',
            'preferred_date' => now()->subDay()->toDateString(),
            'preferred_time' => '',
            'name' => '',
            'email' => 'not-an-email',
            'phone' => '12345',
            'consent' => '',
            'g-recaptcha-response' => '',
        ]));

        $response->assertStatus(422)
            ->assertJsonValidationErrors([
                'region',
                'user_type',
                'preferred_date',
                'preferred_time',
                'name',
                'email',
                'phone',
                'consent',
                'g-recaptcha-response',
            ])
            ->assertJsonMissingValidationErrors(['plan']);

        $this->assertArrayNotHasKey('calendly_url', $response->json());
        $this->assertSame(0, BookDemoRequest::count());
        Mail::assertNothingSent();
    }

    public function test_existing_admin_lead_plan_data_is_unchanged(): void
    {
        $existing = BookDemoRequest::create([
            'region' => 'Canada',
            'user_type' => 'Business',
            'plan' => 'Business Pro – $99 / month',
            'preferred_date' => now()->addDays(3)->toDateString(),
            'preferred_time' => '09:00 AM - 09:30 AM',
            'name' => 'Existing Lead',
            'email' => 'existing.lead@example.com',
            'company' => 'Existing Co',
            'phone' => '+14155550100',
            'message' => 'Historical demo request',
            'ip_address' => '127.0.0.1',
            'is_read' => true,
        ]);

        $this->postJson(route('book-demo.store'), $this->validPayload())->assertOk();

        $existing->refresh();

        $this->assertSame('Business Pro – $99 / month', $existing->plan);
        $this->assertSame('Existing Lead', $existing->name);
        $this->assertSame('existing.lead@example.com', $existing->email);
        $this->assertSame('Canada', $existing->region);
        $this->assertSame('Business', $existing->user_type);
        $this->assertTrue($existing->is_read);
        $this->assertSame(2, BookDemoRequest::count());

        $this->assertSame(BookDemoRequest::class, BookDemoRequestResource::getModel());

        $adminResource = file_get_contents(app_path('Filament/Resources/BookDemoRequestResource.php'));
        $adminList = file_get_contents(app_path('Filament/Resources/BookDemoRequestResource/Pages/ListBookDemoRequests.php'));

        $this->assertIsString($adminResource);
        $this->assertIsString($adminList);
        $this->assertStringContainsString("TextColumn::make('plan')", $adminResource);
        $this->assertStringContainsString("TextEntry::make('plan')", $adminResource);
        $this->assertStringContainsString("'Plan'", $adminList);
    }

    public function test_lead_is_saved_and_calendly_url_is_returned_when_notification_mail_fails(): void
    {
        $this->mock(OutboundMail::class, function ($mock): void {
            $mock->shouldReceive('send')->once()->andThrow(new RuntimeException('smtp down'));
        });

        $response = $this->postJson(route('book-demo.store'), $this->validPayload());

        $response->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('calendly_url', 'https://calendly.com/officemailit01/30min');

        $this->assertSame(1, BookDemoRequest::count());
        $this->assertSame('Jordan Demo', BookDemoRequest::query()->first()->name);
    }
}
