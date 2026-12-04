<?php

namespace Tests\Unit;

use App\Models\WebsiteSetting;
use App\Services\Sitemap\SitemapSettings;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SitemapSettingsTest extends TestCase
{
    use RefreshDatabase;

    public function test_content_type_enabled_false_persists_after_save_shape(): void
    {
        WebsiteSetting::set('sitemap_content_types', json_encode([
            'post' => [
                'enabled' => false,
                'changefreq' => 'weekly',
                'priority' => '0.6',
            ],
        ]), 'seo');

        $types = app(SitemapSettings::class)->contentTypes();

        $this->assertFalse($types['post']['enabled']);
        $this->assertTrue($types['page']['enabled']);
    }

    public function test_resolve_toggle_value_handles_common_false_representations(): void
    {
        $this->assertFalse(SitemapSettings::resolveToggleValue(false, true));
        $this->assertFalse(SitemapSettings::resolveToggleValue(0, true));
        $this->assertFalse(SitemapSettings::resolveToggleValue('0', true));
        $this->assertFalse(SitemapSettings::resolveToggleValue('false', true));
        $this->assertTrue(SitemapSettings::resolveToggleValue(true, false));
        $this->assertTrue(SitemapSettings::resolveToggleValue(1, false));
        $this->assertTrue(SitemapSettings::resolveToggleValue('1', false));
    }
}