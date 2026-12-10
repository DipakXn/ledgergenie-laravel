<?php

namespace Tests\Feature;

use App\Models\BookDemoRequest;
use App\Models\WebsiteSetting;
use App\Services\Calendly\CalendlyCompletionToken;
use App\Services\Calendly\CalendlySettings;
use App\Services\Mail\OutboundMail;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Routing\Middleware\ThrottleRequests;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

/**
 * Calendly booking import checks.
 *
 * The table is created on the guarded sqlite :memory: connection for this
 * process only. These tests do not migrate, refresh, wipe, or write to the
 * application database.
 */
class BookDemoCalendlyImportTest extends TestCase
{
    private string $eventUri = 'https://api.calendly.com/scheduled_events/evt-1';

    private string $inviteeUri = 'https://api.calendly.com/scheduled_events/evt-1/invitees/inv-1';

    private string $eventTypeUri = 'https://api.calendly.com/event_types/demo-30';

    private string $bookDemoUrl = 'https://calendly.com/officemailit01/30min';

    /**
     * @var array<int, object>
     */
    private array $logEvents = [];

    protected function setUp(): void
    {
        parent::setUp();

        $this->assertIsolatedMemoryDatabase();

        Http::preventStrayRequests();
        $this->withoutMiddleware(ThrottleRequests::class);
        $this->logEvents = [];
        Log::listen(function (object $event): void {
            $this->logEvents[] = $event;
        });

        Schema::create('book_demo_requests', function (Blueprint $table) {
            $table->id();
            $table->string('region', 100);
            $table->string('user_type', 50);
            $table->string('plan', 150);
            $table->date('preferred_date');
            $table->string('preferred_time', 50);
            $table->string('name', 100);
            $table->text('email');
            $table->string('company', 150)->nullable();
            $table->text('phone')->nullable();
            $table->text('message')->nullable();
            $table->string('calendly_invitee_uri', 255)->nullable()->unique();
            $table->string('ip_address', 45)->nullable();
            $table->boolean('is_read')->default(false);
            $table->timestamps();
        });

        Schema::create('website_settings', function (Blueprint $table) {
            $table->id();
            $table->string('key', 100)->unique();
            $table->text('value')->nullable();
            $table->string('group', 50)->default('general');
            $table->timestamps();
        });

        $settings = app(CalendlySettings::class);
        $settings->storeMeetingUrl($this->bookDemoUrl);
        $settings->storeApiToken('test-token');
    }

    protected function tearDown(): void
    {
        $this->assertIsolatedMemoryDatabase();
        Schema::dropIfExists('book_demo_requests');
        Schema::dropIfExists('website_settings');

        parent::tearDown();
    }

    public function test_calendly_token_endpoint_returns_a_signed_token(): void
    {
        $response = $this->getJson(route('book-demo.calendly-token'));

        $response->assertOk()
            ->assertJsonPath('success', true);

        $token = $response->json('token');
        $this->assertIsString($token);
        $this->assertTrue(app(CalendlyCompletionToken::class)->verify($token));
    }

    public function test_calendly_completion_rejects_an_invalid_token_before_calling_the_api(): void
    {
        $this->mock(OutboundMail::class, function ($mock): void {
            $mock->shouldReceive('queue')->never();
        });

        $response = $this->postJson(route('book-demo.calendly'), $this->validCalendlyPayload([
            'completion_token' => 'not-a-valid-token',
        ]));

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['completion_token']);

        $this->assertSame(0, BookDemoRequest::query()->count());
        Http::assertNothingSent();
    }

    public function test_a_completed_calendly_booking_is_saved_from_the_api_response(): void
    {
        $this->expectAdminNotification();
        $this->fakeCalendlyBooking();

        $response = $this->postJson(route('book-demo.calendly'), $this->validCalendlyPayload([
            'name' => 'Browser Name',
            'email' => 'browser@example.com',
            'region' => 'Browser Region',
            'user_type' => 'Browser Type',
            'phone' => '+10000000000',
            'company' => 'Browser Company',
            'message' => 'Browser message',
            'preferred_date' => '2020-01-01',
            'preferred_time' => '1:00 AM - 1:30 AM',
        ]));

        $response->assertOk()->assertJsonPath('success', true);

        $lead = BookDemoRequest::query()->first();

        $this->assertNotNull($lead);
        $this->assertSame('Jane Smith', $lead->name);
        $this->assertSame('jane.smith@example.com', $lead->email);
        $this->assertSame('United States', $lead->region);
        $this->assertSame('CPA', $lead->user_type);
        $this->assertSame('+14155552671', $lead->phone);
        $this->assertSame('Acme Books', $lead->company);
        $this->assertSame('2026-09-25', $lead->preferred_date->toDateString());
        $this->assertSame('10:00 AM - 10:30 AM', $lead->preferred_time);
        $this->assertStringContainsString('Bring the QBO file.', (string) $lead->message);
        $this->assertSame($this->inviteeUri, $lead->calendly_invitee_uri);
        $this->assertNotSame('Browser Name', $lead->name);
        $this->assertNotSame('browser@example.com', $lead->email);

        Http::assertSent(function ($request) {
            return $request->url() === $this->inviteeUri
                && $request->hasHeader('Authorization', 'Bearer test-token');
        });
    }

    public function test_custom_questions_map_onto_the_existing_lead_fields(): void
    {
        $this->expectAdminNotification();
        $this->fakeCalendlyBooking();

        $this->postJson(route('book-demo.calendly'), $this->validCalendlyPayload())->assertOk();

        $lead = BookDemoRequest::query()->firstOrFail();

        $this->assertSame('United States', $lead->region);
        $this->assertSame('CPA', $lead->user_type);
        $this->assertSame('+14155552671', $lead->phone);
        $this->assertSame('Acme Books', $lead->company);
        $this->assertStringContainsString('Please share anything that will help prepare for our meeting.', (string) $lead->message);
        $this->assertStringContainsString('Bring the QBO file.', (string) $lead->message);
    }

    public function test_the_same_invitee_uri_does_not_create_a_second_lead(): void
    {
        $this->expectAdminNotification();
        $this->fakeCalendlyBooking();

        $payload = $this->validCalendlyPayload();

        $this->postJson(route('book-demo.calendly'), $payload)->assertOk();
        $this->postJson(route('book-demo.calendly'), $payload)->assertOk();

        $this->assertSame(1, BookDemoRequest::query()->count());
    }

    public function test_a_booking_for_a_different_event_type_is_not_saved(): void
    {
        $this->mock(OutboundMail::class, function ($mock): void {
            $mock->shouldReceive('queue')->never();
        });

        $this->fakeCalendlyBooking('https://calendly.com/officemailit01/other');

        $response = $this->postJson(route('book-demo.calendly'), $this->validCalendlyPayload());

        $response->assertStatus(422)->assertJsonPath('success', false);
        $this->assertSame(0, BookDemoRequest::query()->count());
    }

    public function test_a_missing_api_token_does_not_create_a_lead(): void
    {
        $this->mock(OutboundMail::class, function ($mock): void {
            $mock->shouldReceive('queue')->never();
        });

        WebsiteSetting::query()->where('key', 'calendly_api_token')->delete();
        WebsiteSetting::flushSettingsCache('calendly_api_token');
        $this->fakeCalendlyBooking();

        $response = $this->postJson(route('book-demo.calendly'), $this->validCalendlyPayload());

        $response->assertStatus(503)->assertJsonPath('success', false);
        $this->assertSame(0, BookDemoRequest::query()->count());
    }

    public function test_a_missing_invitee_uri_does_not_call_calendly_or_create_a_lead(): void
    {
        $this->mock(OutboundMail::class, function ($mock): void {
            $mock->shouldReceive('queue')->never();
        });

        $response = $this->postJson(route('book-demo.calendly'), [
            'event_uri' => $this->eventUri,
            'completion_token' => CalendlyCompletionToken::TEST_BYPASS_TOKEN,
        ]);

        $response->assertStatus(422)->assertJsonValidationErrors(['invitee_uri']);
        $this->assertSame(0, BookDemoRequest::query()->count());
        Http::assertNothingSent();
    }

    public function test_calendly_401_does_not_create_a_lead_or_expose_the_token(): void
    {
        $this->assertApiFailureDoesNotCreateALead(401, 502);
    }

    public function test_calendly_403_does_not_create_a_lead_or_expose_the_token(): void
    {
        $this->assertApiFailureDoesNotCreateALead(403, 502);
    }

    public function test_calendly_404_does_not_create_a_lead_or_expose_the_token(): void
    {
        $this->assertApiFailureDoesNotCreateALead(404, 422);
    }

    public function test_an_existing_lead_is_left_unchanged(): void
    {
        $this->expectAdminNotification();

        $existing = BookDemoRequest::create([
            'region' => 'Canada',
            'user_type' => 'Business',
            'plan' => 'Business Pro',
            'preferred_date' => '2026-10-02',
            'preferred_time' => '09:00 AM - 09:30 AM',
            'name' => 'Existing Lead',
            'email' => 'existing.lead@example.com',
            'company' => 'Existing Co',
            'phone' => '+14155550100',
            'message' => 'Historical demo request',
            'calendly_invitee_uri' => null,
            'ip_address' => '127.0.0.1',
            'is_read' => true,
        ]);

        $this->fakeCalendlyBooking();

        $this->postJson(route('book-demo.calendly'), $this->validCalendlyPayload())->assertOk();

        $existing->refresh();

        $this->assertSame('Existing Lead', $existing->name);
        $this->assertSame('existing.lead@example.com', $existing->email);
        $this->assertSame('Canada', $existing->region);
        $this->assertSame('Business', $existing->user_type);
        $this->assertSame('Business Pro', $existing->plan);
        $this->assertNull($existing->calendly_invitee_uri);
        $this->assertTrue($existing->is_read);
        $this->assertSame(2, BookDemoRequest::query()->count());
    }

    public function test_the_new_column_is_nullable_and_unique_and_the_migration_only_adds_it(): void
    {
        $column = collect(Schema::getColumns('book_demo_requests'))
            ->firstWhere('name', 'calendly_invitee_uri');
        $index = collect(Schema::getIndexes('book_demo_requests'))
            ->first(fn (array $index) => in_array('calendly_invitee_uri', $index['columns'], true));

        $this->assertIsArray($column);
        $this->assertTrue($column['nullable']);
        $this->assertNull($column['default']);
        $this->assertIsArray($index);
        $this->assertTrue($index['unique']);

        $migration = file_get_contents(database_path('migrations/2026_09_24_000000_add_calendly_invitee_uri_to_book_demo_requests_table.php'));
        $this->assertIsString($migration);

        preg_match('/function up\(\): void\s*\{([\s\S]*?)\n    \}/', $migration, $up);

        $this->assertArrayHasKey(1, $up);
        $this->assertStringContainsString("string('calendly_invitee_uri', 255)->nullable()->unique()", $up[1]);
        $this->assertStringNotContainsString('default(', $up[1]);
        $this->assertStringNotContainsString('drop', strtolower($up[1]));
        $this->assertStringNotContainsString('truncate', strtolower($up[1]));
        $this->assertStringNotContainsString('delete', strtolower($up[1]));
    }

    private function assertApiFailureDoesNotCreateALead(int $calendlyStatus, int $responseStatus): void
    {
        $this->mock(OutboundMail::class, function ($mock): void {
            $mock->shouldReceive('queue')->never();
        });

        Http::fake([
            $this->inviteeUri => Http::response(['title' => 'Error', 'message' => 'secret body', 'token' => 'test-token'], $calendlyStatus),
        ]);

        $response = $this->postJson(route('book-demo.calendly'), $this->validCalendlyPayload());

        $response->assertStatus($responseStatus)
            ->assertJsonPath('success', false)
            ->assertJsonPath('message', 'Your demo time is reserved with Calendly. We could not save a copy of the details.');

        $body = $response->getContent();
        $this->assertIsString($body);
        $this->assertStringNotContainsString('test-token', $body);
        $this->assertStringNotContainsString('secret body', $body);
        $this->assertStringNotContainsString('saved', strtolower($body));
        $this->assertSame(0, BookDemoRequest::query()->count());

        $match = collect($this->logEvents)->first(function (object $event) use ($calendlyStatus): bool {
            $context = $event->context ?? [];
            $encoded = json_encode($context);

            return ($event->message ?? null) === 'Calendly booking lookup failed'
                && ($context['status'] ?? null) === $calendlyStatus
                && is_string($encoded)
                && ! str_contains($encoded, 'test-token')
                && ! str_contains($encoded, 'secret body');
        });

        $this->assertNotNull($match);
    }

    /**
     * @param  array<string, mixed>  $overrides
     * @return array<string, mixed>
     */
    private function validCalendlyPayload(array $overrides = []): array
    {
        return array_merge([
            'event_uri' => $this->eventUri,
            'invitee_uri' => $this->inviteeUri,
            'completion_token' => CalendlyCompletionToken::TEST_BYPASS_TOKEN,
        ], $overrides);
    }

    private function expectAdminNotification(): void
    {
        $this->mock(OutboundMail::class, function ($mock): void {
            $mock->shouldReceive('queue')->once();
        });
    }

    private function fakeCalendlyBooking(?string $schedulingUrl = null): void
    {
        Http::fake([
            $this->inviteeUri => Http::response([
                'resource' => [
                    'uri' => $this->inviteeUri,
                    'event' => $this->eventUri,
                    'name' => 'Jane Smith',
                    'email' => 'jane.smith@example.com',
                    'timezone' => 'Asia/Kolkata',
                    'questions_and_answers' => [
                        ['question' => 'Region / Country', 'answer' => 'United States', 'position' => 0],
                        ['question' => 'I am', 'answer' => 'CPA', 'position' => 1],
                        ['question' => 'Contact Number', 'answer' => '+14155552671', 'position' => 2],
                        ['question' => 'Company Name', 'answer' => 'Acme Books', 'position' => 3],
                        ['question' => 'Please share anything that will help prepare for our meeting.', 'answer' => 'Bring the QBO file.', 'position' => 4],
                    ],
                ],
            ]),
            $this->eventUri => Http::response([
                'resource' => [
                    'uri' => $this->eventUri,
                    'event_type' => $this->eventTypeUri,
                    'start_time' => '2026-09-25T04:30:00.000000Z',
                    'end_time' => '2026-09-25T05:00:00.000000Z',
                    'event_guests' => [],
                ],
            ]),
            $this->eventTypeUri => Http::response([
                'resource' => [
                    'uri' => $this->eventTypeUri,
                    'scheduling_url' => $schedulingUrl ?? $this->bookDemoUrl,
                ],
            ]),
        ]);
    }

    private function assertIsolatedMemoryDatabase(): void
    {
        $connection = (string) config('database.default');
        $driver = (string) config("database.connections.{$connection}.driver");
        $database = (string) config("database.connections.{$connection}.database");

        if ($driver !== 'sqlite' || $database !== ':memory:') {
            $this->fail('Refusing to create a test table outside sqlite :memory:.');
        }
    }
}
