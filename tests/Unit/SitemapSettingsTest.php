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

    public function test_registry_includes_case_study_content_type(): void
    {
        $this->assertArrayHasKey('case_study', config('sitemap.content_types', []));

        $types = app(SitemapSettings::class)->contentTypes();

        $this->assertArrayHasKey('case_study', $types);
        $this->assertTrue($types['case_study']['enabled']);
        $this->assertSame('case-study-sitemap.xml', $types['case_study']['filename']);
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