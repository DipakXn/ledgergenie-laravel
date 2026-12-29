<?php

namespace Tests\Unit;

use App\Models\Page;
use App\Support\PageTemplates;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PageTemplatesTest extends TestCase
{
    use RefreshDatabase;

    public function test_registry_includes_existing_marketing_templates(): void
    {
        $options = PageTemplates::options();

        $this->assertSame('Home', $options['home']);
        $this->assertSame('Pricing', $options['pricing']);
        $this->assertSame('Why Us', $options['why-us']);
        $this->assertSame('Contact Us', $options['contact']);
        $this->assertSame('Privacy Policy', $options['privacy']);
        $this->assertSame('Terms & Conditions', $options['terms']);
    }

    public function test_view_mapping_points_at_existing_blade_templates(): void
    {
        $this->assertSame('pages.home', PageTemplates::viewFor('home'));
        $this->assertSame('pages.pricing', PageTemplates::viewFor('pricing'));
        $this->assertSame('pages.why-us', PageTemplates::viewFor('why-us'));
        $this->assertSame('pages.contact', PageTemplates::viewFor('contact'));
        $this->assertSame('pages.privacy', PageTemplates::viewFor('privacy'));
        $this->assertSame('pages.terms-and-conditions', PageTemplates::viewFor('terms'));

        foreach (array_keys(PageTemplates::options()) as $key) {
            $this->assertTrue(view()->exists(PageTemplates::viewFor($key)));
        }
    }

    public function test_slug_fallback_preserves_privacy_and_terms_view_names(): void
    {
        $this->assertSame('home', PageTemplates::keyForSlug('/'));
        $this->assertSame('privacy', PageTemplates::keyForSlug('privacy-policy'));
        $this->assertSame('terms', PageTemplates::keyForSlug('terms-and-conditions'));
        $this->assertSame('contact', PageTemplates::keyForSlug('contact-us'));

        $this->assertSame('pages.privacy', PageTemplates::legacyViewForSlug('privacy-policy'));
        $this->assertSame('pages.terms-and-conditions', PageTemplates::legacyViewForSlug('terms-and-conditions'));
    }

    public function test_resolve_view_uses_selected_template_instead_of_slug(): void
    {
        $page = new Page([
            'slug' => 'custom-landing',
            'template' => 'home',
        ]);

        $this->assertSame('pages.home', PageTemplates::resolveView($page));
    }

    public function test_resolve_view_falls_back_to_slug_when_template_is_empty(): void
    {
        $page = new Page([
            'slug' => 'pricing',
            'template' => null,
        ]);

        $this->assertSame('pages.pricing', PageTemplates::resolveView($page));
    }

    public function test_unknown_template_does_not_resolve(): void
    {
        $page = new Page([
            'slug' => 'missing-page',
            'template' => 'does-not-exist',
        ]);

        $this->assertNull(PageTemplates::resolveView($page));
    }

    public function test_unregistered_template_resolves_when_its_blade_file_exists(): void
    {
        $root = sys_get_temp_dir().DIRECTORY_SEPARATOR.'lg-page-views-'.uniqid();
        mkdir($root.DIRECTORY_SEPARATOR.'pages', 0777, true);
        file_put_contents($root.DIRECTORY_SEPARATOR.'pages'.DIRECTORY_SEPARATOR.'about-us.blade.php', '<h1>About</h1>');
        view()->addLocation($root);

        $page = new Page([
            'slug' => 'later-slug',
            'template' => 'about-us',
        ]);

        $this->assertSame('pages.about-us', PageTemplates::resolveView($page));
        $this->assertFalse(PageTemplates::isRegistryKey('about-us'));
        $this->assertTrue(PageTemplates::isRegistryKey('home'));
        $this->assertContains('contact', PageTemplates::reservedNewSlugs());
        $this->assertContains('terms', PageTemplates::reservedNewSlugs());
        $this->assertNotContains('terms-and-conditions', PageTemplates::reservedNewSlugs());
        $this->assertNotContains('pricing', PageTemplates::reservedNewSlugs());
        $this->assertNotContains('/', PageTemplates::reservedNewSlugs());
    }
}
