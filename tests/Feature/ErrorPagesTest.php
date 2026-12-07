<?php

namespace Tests\Feature;

use Illuminate\Contracts\Debug\ExceptionHandler;
use Illuminate\Http\Request;
use Illuminate\Testing\TestResponse;
use Symfony\Component\HttpKernel\Exception\HttpException;
use Tests\TestCase;

class ErrorPagesTest extends TestCase
{
    /**
     * Custom HTML pages for the HTTP statuses Laravel renders from resources/views/errors.
     */
    public function test_each_http_status_renders_its_custom_page(): void
    {
        $pages = [
            400 => ['Bad Request', "couldn't be processed"],
            401 => ['Unauthorized', 'signed in'],
            403 => ['Forbidden', "don't have permission"],
            405 => ['Method Not Allowed', "doesn't accept the kind of request"],
            419 => ['Page Expired', 'session expired'],
            429 => ['Too Many Requests', 'too many requests'],
            500 => ['Server Error', 'Something went wrong on our side'],
        ];

        foreach ($pages as $status => [$heading, $snippet]) {
            $response = $this->renderHttpError($status);

            $response->assertStatus($status);
            $response->assertSee($heading);
            $response->assertSee($snippet);
            $response->assertSee((string) $status);
            $response->assertSee('Back to Home');
            $response->assertSee('Contact Support');
            $response->assertSee('Or explore popular pages');
            $response->assertSee('bg-grid-pattern', false);
            $response->assertSee('error-status-icon', false);
            $response->assertSee($heading.' | LedgerGenie', false);
            $response->assertSee('noindex, nofollow', false);
        }
    }

    /**
     * Maintenance mode uses a standalone layout without site chrome.
     */
    public function test_service_unavailable_page_uses_scheduled_maintenance_design(): void
    {
        $response = $this->renderHttpError(503);

        $response->assertStatus(503);
        $response->assertSee('Be Back Soon!');
        $response->assertSee('Scheduled maintenance', false);
        $response->assertSee('performing scheduled maintenance to improve your experience');
        $response->assertSee('maintenance-card', false);
        $response->assertSee('maintenance-page', false);
        $response->assertSee('Scheduled Maintenance | LedgerGenie', false);
        $response->assertSee('noindex, nofollow', false);
        $response->assertDontSee('site-header', false);
        $response->assertDontSee('Back to Home');
        $response->assertDontSee('Or explore popular pages');
        $response->assertDontSee('bg-grid-pattern', false);
    }

    /**
     * The original 404 copy, actions, and layout stay in place.
     */
    public function test_not_found_page_keeps_existing_content(): void
    {
        $response = $this->renderHttpError(404);

        $response->assertStatus(404);
        $response->assertSee('Page Not Found');
        $response->assertSee("doesn't exist, has been removed, or was typed incorrectly");
        $response->assertSee("Let's get you back to automating your bookkeeping!");
        $response->assertSee('Back to Home');
        $response->assertSee('Contact Support');
        $response->assertSee('Why LedgerGenie');
        $response->assertSee('Pricing Plans');
        $response->assertSee('Book a Demo');
        $response->assertDontSee('error-status-icon', false);
        $response->assertSee('name="robots" content="noindex, follow', false);
        $response->assertDontSee('name="robots" content="noindex, nofollow', false);
        $response->assertDontSee('name="robots" content="index, follow', false);
    }

    /**
     * A real POST to a GET-only page is served by the 405 view.
     */
    public function test_post_to_get_only_page_renders_method_not_allowed(): void
    {
        $response = $this->post('/pricing/');

        $response->assertStatus(405);
        $response->assertSee('Method Not Allowed');
        $response->assertSee("doesn't accept the kind of request");
    }

    /**
     * Statuses without a dedicated view still use the branded fallback.
     */
    public function test_unlisted_client_and_server_errors_use_branded_fallbacks(): void
    {
        $clientError = $this->renderHttpError(408);
        $clientError->assertStatus(408);
        $clientError->assertSee('Request Timeout');
        $clientError->assertSee("couldn't complete that request");
        $clientError->assertSee('noindex, nofollow', false);

        $serverError = $this->renderHttpError(502);
        $serverError->assertStatus(502);
        $serverError->assertSee('Bad Gateway');
        $serverError->assertSee('Something went wrong on our side');
        $serverError->assertSee('noindex, nofollow', false);
    }

    private function renderHttpError(int $status): TestResponse
    {
        $response = app(ExceptionHandler::class)->render(
            Request::create('/pricing/', 'GET'),
            HttpException::fromStatusCode($status),
        );

        return TestResponse::fromBaseResponse($response);
    }
}
