<?php

namespace Tests\Feature;

use App\Models\Page;
use App\Models\UrlRedirect;
use App\Modules\Blog\Models\Article;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UrlRedirectTest extends TestCase
{
    use RefreshDatabase;

    public function test_exact_redirect_runs_for_an_unknown_path_and_preserves_the_query_string(): void
    {
        $redirect = $this->makeRedirect('/old-page/', '/new-target/');

        $slash = $this->get('/old-page');
        $slash->assertStatus(301);
        $this->assertSame('/old-page/', parse_url((string) $slash->headers->get('Location'), PHP_URL_PATH));

        $response = $this->get('/old-page/?utm=1');
        $response->assertStatus(301);
        $this->assertStringEndsWith('/new-target/?utm=1', (string) $response->headers->get('Location'));
        $this->assertStringContainsString('max-age=300', (string) $response->headers->get('Cache-Control'));
        $this->assertStringNotContainsString('s-maxage=86400', (string) $response->headers->get('Cache-Control'));
        $this->assertSame(1, $redirect->fresh()->hit_count);
    }

    public function test_temporary_redirects_are_not_stored(): void
    {
        $this->makeRedirect('/temporary-page/', '/later/', 302);

        $response = $this->get('/temporary-page/');
        $response->assertStatus(302);
        $this->assertStringEndsWith('/later/', (string) $response->headers->get('Location'));
        $this->assertStringContainsString('no-store', (string) $response->headers->get('Cache-Control'));

        $this->makeRedirect('/temporary-redirect/', 'https://example.com/away', 307);
        $temporary = $this->get('/temporary-redirect/');
        $temporary->assertStatus(307);
        $this->assertSame('https://example.com/away', $temporary->headers->get('Location'));
        $this->assertStringContainsString('no-store', (string) $temporary->headers->get('Cache-Control'));
    }

    public function test_head_requests_redirect_without_counting_a_hit(): void
    {
        $redirect = $this->makeRedirect('/head-page/', '/head-target/');

        $this->head('/head-page/')->assertStatus(301);
        $this->assertSame(0, $redirect->fresh()->hit_count);
    }

    public function test_gone_and_legal_responses_keep_their_status_and_are_not_indexed(): void
    {
        $this->makeRedirect('/gone-page/', null, 410);
        $gone = $this->get('/gone-page/');
        $gone->assertStatus(410);
        $gone->assertHeaderMissing('Location');
        $gone->assertSee('noindex', false);
        $gone->assertSee('Content Deleted');

        $this->makeRedirect('/legal-page/', null, 451);
        $legal = $this->get('/legal-page/');
        $legal->assertStatus(451);
        $legal->assertHeaderMissing('Location');
        $legal->assertSee('noindex', false);
        $legal->assertSee('Unavailable For Legal Reasons');
    }

    public function test_inactive_trashed_and_unknown_paths_still_return_the_branded_404(): void
    {
        $inactive = $this->makeRedirect('/inactive-page/', '/new-target/', active: false);
        $this->get('/inactive-page/')->assertNotFound()->assertSee('Page Not Found');

        $inactive->update(['is_active' => true]);
        $inactive->delete();
        $this->get('/inactive-page/')->assertNotFound()->assertSee('Page Not Found');

        $this->get('/nothing-matches-here/')->assertNotFound()->assertSee('Page Not Found');
    }

    public function test_published_pages_and_articles_win_over_a_stored_rule(): void
    {
        Page::create([
            'title' => 'Still Live',
            'slug' => 'still-live',
            'template' => 'home',
            'status' => 'published',
        ]);
        $this->makeRedirect('/still-live/', '/moved/');
        $this->get('/still-live/')->assertOk();

        Article::factory()->published()->create([
            'title' => 'Live note',
            'slug' => 'live-note',
        ]);
        $this->makeRedirect('/blog/live-note/', '/moved/');
        $this->get('/blog/live-note/')->assertOk();

        $this->makeRedirect('/blogs/', '/moved/');
        $this->get('/blogs/')->assertOk();
    }

    public function test_pattern_rules_match_only_after_an_exact_miss(): void
    {
        $this->makeRedirect('/thank', '/thanks/', matchType: 'contains');
        $this->makeRedirect('/legacy-.*', '/legacy-home/', matchType: 'regex');
        $this->makeRedirect('/campaign', '/campaigns/', matchType: 'starts_with');

        $this->get('/thanks-you-for-cloud/')
            ->assertStatus(301);
        $this->assertStringEndsWith('/thanks/', (string) $this->get('/thanks-you-for-cloud/')->headers->get('Location'));

        $this->get('/legacy-offer/')
            ->assertRedirect();
        $this->assertStringEndsWith('/legacy-home/', (string) $this->get('/legacy-offer/')->headers->get('Location'));

        $this->get('/campaign-spring/')
            ->assertStatus(301);
        $this->assertStringEndsWith('/campaigns/', (string) $this->get('/campaign-spring/')->headers->get('Location'));
    }

    public function test_saved_changes_replace_the_cached_target(): void
    {
        $redirect = $this->makeRedirect('/cached-page/', '/first-target/');
        $this->get('/cached-page/')->assertStatus(301);

        $redirect->update(['destination_url' => '/second-target/']);

        $response = $this->get('/cached-page/');
        $response->assertStatus(301);
        $this->assertStringEndsWith('/second-target/', (string) $response->headers->get('Location'));
    }

    public function test_admin_livewire_and_robots_paths_are_not_rewritten(): void
    {
        $this->makeRedirect('/lg-admin/missing-tool/', '/new-target/');
        $this->makeRedirect('/livewire/missing-component/', '/new-target/');
        $this->makeRedirect('/robots.txt', '/new-target/');

        $admin = $this->get('/lg-admin/missing-tool');
        $this->assertStringNotContainsString('/new-target/', (string) $admin->headers->get('Location'));

        $livewire = $this->get('/livewire/missing-component');
        $this->assertStringNotContainsString('/new-target/', (string) $livewire->headers->get('Location'));

        $robots = $this->get('/robots.txt');
        $this->assertStringNotContainsString('/new-target/', (string) $robots->headers->get('Location'));
    }

    private function makeRedirect(
        string $source,
        ?string $destination,
        int $status = 301,
        bool $active = true,
        string $matchType = 'exact',
    ): UrlRedirect {
        $redirect = UrlRedirect::query()->create([
            'destination_url' => $destination,
            'status_code' => $status,
            'is_active' => $active,
        ]);

        $redirect->sources()->create([
            'source_url' => $source,
            'match_type' => $matchType,
            'ignore_case' => false,
        ]);

        return $redirect;
    }
}
