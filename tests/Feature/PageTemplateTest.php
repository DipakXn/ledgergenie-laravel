<?php

namespace Tests\Feature;

use App\Models\Page;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PageTemplateTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_existing_pages_are_seeded_with_their_templates(): void
    {
        $this->assertSame('home', Page::where('slug', '/')->value('template'));
        $this->assertSame('pricing', Page::where('slug', 'pricing')->value('template'));
        $this->assertSame('why-us', Page::where('slug', 'why-us')->value('template'));
        $this->assertSame('contact', Page::where('slug', 'contact-us')->value('template'));
        $this->assertSame('privacy', Page::where('slug', 'privacy-policy')->value('template'));
        $this->assertSame('terms', Page::where('slug', 'terms-and-conditions')->value('template'));
    }

    public function test_existing_pages_render_their_blade_templates_and_seo(): void
    {
        $this->get('/')->assertOk()
            ->assertSee('AI-Powered Bookkeeping Automation', false)
            ->assertSee('<title>Ledger Genie | AI Bookkeeping Automation for CPA Firms and SMBs</title>', false);

        $this->get('/pricing/')->assertOk()
            ->assertSee('Plans that scale with your business', false);

        $this->get('/why-us/')->assertOk()
            ->assertSee('Why Ledger Genie', false);

        $this->get('/contact-us/')->assertOk()
            ->assertSee('Direct Support & Inquiries', false);

        $this->get('/privacy-policy/')->assertOk()
            ->assertSee('LEDGER GENIE PRIVACY POLICY', false);

        $this->get('/terms-and-conditions/')->assertOk()
            ->assertSee('TERMS AND CONDITIONS OF USE', false);
    }

    public function test_template_selection_is_independent_of_slug(): void
    {
        Page::create([
            'title' => 'Alternate Home',
            'slug' => 'alternate-home',
            'template' => 'home',
            'status' => 'published',
            'published_at' => now(),
            'meta_title' => 'Alternate Home | LedgerGenie',
        ]);

        $this->get('/alternate-home/')
            ->assertOk()
            ->assertSee('AI-Powered Bookkeeping Automation', false)
            ->assertSee('<title>Alternate Home | LedgerGenie</title>', false);
    }

    public function test_unknown_template_returns_404(): void
    {
        $page = Page::create([
            'title' => 'Broken Template Page',
            'slug' => 'broken-template',
            'template' => 'missing-template',
            'status' => 'draft',
        ]);

        \Illuminate\Support\Facades\DB::table('pages')->where('id', $page->id)->update([
            'status' => 'published',
            'published_at' => now(),
        ]);

        $this->get('/broken-template/')->assertNotFound();
    }
}
