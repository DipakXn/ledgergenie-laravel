<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Database\Seeders\DatabaseSeeder;
use Tests\TestCase;

class TrailingSlashTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    /**
     * Test that named routes generate URLs with trailing slashes.
     */
    public function test_named_routes_generate_urls_with_trailing_slashes(): void
    {
        $this->assertStringEndsWith('/pricing/', route('pricing'));
        $this->assertStringEndsWith('/why-us/', route('why-us'));
        $this->assertStringEndsWith('/contact-us/', route('contact'));
        $this->assertStringEndsWith('/privacy-policy/', route('privacy'));
        $this->assertStringEndsWith('/terms-and-conditions/', route('terms'));
    }

    /**
     * Test that requests with trailing slashes return 200 OK status.
     */
    public function test_trailing_slash_urls_return_200_ok(): void
    {
        $this->get('/pricing/')->assertStatus(200);
        $this->get('/why-us/')->assertStatus(200);
        $this->get('/contact-us/')->assertStatus(200);
        $this->get('/privacy-policy/')->assertStatus(200);
        $this->get('/terms-and-conditions/')->assertStatus(200);
    }

    /**
     * Test that non-trailing slash GET requests redirect (301) to trailing slash URLs.
     */
    public function test_non_trailing_slash_urls_redirect_to_trailing_slash(): void
    {
        $this->get('/pricing')->assertRedirect('/pricing/')->assertStatus(301);
        $this->get('/why-us')->assertRedirect('/why-us/')->assertStatus(301);
        $this->get('/contact-us')->assertRedirect('/contact-us/')->assertStatus(301);
    }

    /**
     * Test that storage and media file URLs do NOT have trailing slashes generated.
     */
    public function test_media_file_urls_do_not_have_trailing_slashes(): void
    {
        $storageUrl = url('/storage/30-07-2026/Ledger-Genie-PNG-Logo.png');
        $this->assertStringEndsWith('/storage/30-07-2026/Ledger-Genie-PNG-Logo.png', $storageUrl);
        $this->assertFalse(str_ends_with($storageUrl, '/'));
    }

    /**
     * Test that trailing slash media file GET requests redirect (301) to clean slash-free URLs.
     */
    public function test_trailing_slash_media_urls_redirect_to_clean_url(): void
    {
        $this->get('/storage/30-07-2026/Ledger-Genie-PNG-Logo.png/')
            ->assertRedirect('/storage/30-07-2026/Ledger-Genie-PNG-Logo.png')
            ->assertStatus(301);
    }
}
