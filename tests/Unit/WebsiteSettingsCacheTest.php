<?php

namespace Tests\Unit;

use App\Models\WebsiteSetting;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Tests\TestCase;

class WebsiteSettingsCacheTest extends TestCase
{
    use RefreshDatabase;

    public function test_settings_are_served_from_a_single_batched_cache_map(): void
    {
        WebsiteSetting::set('site_name', 'LedgerGenie', 'general');
        WebsiteSetting::set('contact_email', 'hello@example.com', 'contact');

        Cache::flush();

        $this->assertSame('LedgerGenie', setting('site_name'));
        $this->assertTrue(Cache::has('settings:all'));
        $this->assertSame('hello@example.com', setting('contact_email'));
    }

    public function test_updating_a_setting_flushes_the_batched_cache(): void
    {
        WebsiteSetting::set('site_name', 'Original', 'general');
        $this->assertSame('Original', setting('site_name'));
        $this->assertTrue(Cache::has('settings:all'));

        WebsiteSetting::set('site_name', 'Updated', 'general');
        $this->assertFalse(Cache::has('settings:all'));
        $this->assertSame('Updated', setting('site_name'));
    }
}
