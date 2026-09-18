<?php

namespace Tests\Feature;

use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DeferredThirdPartyScriptsTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_homepage_does_not_load_recaptcha_or_chatmaven_on_the_critical_path(): void
    {
        $response = $this->get('/');

        $response->assertOk();
        $html = $response->getContent();

        $this->assertDoesNotMatchRegularExpression(
            '/<script[^>]+src=["\']https:\/\/www\.google\.com\/recaptcha\/api\.js/',
            $html
        );
        $this->assertDoesNotMatchRegularExpression(
            '/<script[^>]+src=["\']https:\/\/live\.chatmaven\.ai\/chat-bot-embed\.js/',
            $html
        );
        $this->assertStringContainsString('id="lg-deferred-chatmaven"', $html);
        $this->assertStringContainsString('live.chatmaven.ai/chat-bot-embed.js', $html);
        $this->assertStringContainsString('fonts/inter/InterVariable-latin.woff2', $html);
        $this->assertStringNotContainsString('inter-v18-latin-400.woff2', $html);
        $this->assertStringNotContainsString('as="image" href="'.asset('images/logo.svg').'"', $html);
    }

    public function test_contact_page_does_not_preload_recaptcha_in_head(): void
    {
        $response = $this->get('/contact-us/');

        $response->assertOk();
        $html = $response->getContent();

        $this->assertDoesNotMatchRegularExpression(
            '/<script[^>]+src=["\']https:\/\/www\.google\.com\/recaptcha\/api\.js/',
            $html
        );
    }
}
