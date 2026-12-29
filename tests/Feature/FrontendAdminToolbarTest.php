<?php

namespace Tests\Feature;

use App\Models\MaintenanceActionLog;
use App\Models\Page;
use App\Models\User;
use App\Modules\Blog\Models\Article;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FrontendAdminToolbarTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_guest_homepage_does_not_render_admin_toolbar(): void
    {
        $response = $this->get('/');

        $response->assertOk();
        $response->assertDontSee('lg-frontend-admin-toolbar', false);
        $response->assertDontSee('>Dashboard</a>', false);
        $this->assertStringContainsString('public', (string) $response->headers->get('Cache-Control'));
    }

    public function test_authenticated_admin_homepage_renders_toolbar_and_private_cache_headers(): void
    {
        $admin = User::factory()->admin()->create();

        $response = $this->actingAs($admin)->get('/');

        $response->assertOk();
        $response->assertSee('lg-frontend-admin-toolbar', false);
        $response->assertSee('>Dashboard</a>', false);
        $response->assertSee('Edit Page', false);
        $cacheControl = (string) $response->headers->get('Cache-Control');
        $this->assertMatchesRegularExpression('/private/', $cacheControl);
        $this->assertMatchesRegularExpression('/no-store/', $cacheControl);
    }

    public function test_author_sees_dashboard_and_new_without_edit_page_or_clear_cache(): void
    {
        $author = User::factory()->author()->create();

        $response = $this->actingAs($author)->get('/');

        $response->assertOk();
        $response->assertSee('>Dashboard</a>', false);
        $response->assertSee('New', false);
        $response->assertDontSee('Edit Page', false);
        $response->assertDontSee('Clear Cache', false);
        $response->assertDontSee('Submissions', false);
    }

    public function test_admin_pricing_page_includes_edit_page_link(): void
    {
        $admin = User::factory()->admin()->create();
        $page = Page::query()->where('slug', 'pricing')->firstOrFail();

        $response = $this->actingAs($admin)->get('/pricing/');

        $response->assertOk();
        $response->assertSee('Edit Page', false);
        $response->assertSee('/lg-admin/pages/'.$page->getKey().'/edit', false);
    }

    public function test_author_blog_post_includes_edit_post_link(): void
    {
        $author = User::factory()->author()->create();
        $article = Article::factory()->published()->create([
            'slug' => 'toolbar-edit-post',
            'title' => 'Toolbar Edit Post Sample',
        ]);

        $response = $this->actingAs($author)->get('/blog/'.$article->slug.'/');

        $response->assertOk();
        $response->assertSee('Edit Post', false);
        $response->assertSee('/lg-admin/articles/'.$article->getKey().'/edit', false);
    }

    public function test_super_admin_user_menu_links_only_to_own_account_edit(): void
    {
        $superAdmin = User::factory()->superAdmin()->create();
        $otherAdmin = User::factory()->admin()->create();

        $response = $this->actingAs($superAdmin)->get('/');

        $response->assertOk();
        $response->assertSee('Edit my account', false);
        $response->assertSee('/lg-admin/users/'.$superAdmin->getKey().'/edit', false);
        $response->assertDontSee('/lg-admin/users/'.$otherAdmin->getKey().'/edit', false);
    }

    public function test_inactive_user_does_not_see_toolbar(): void
    {
        $admin = User::factory()->admin()->inactive()->create();

        $response = $this->actingAs($admin)->get('/');

        $response->assertOk();
        $response->assertDontSee('lg-frontend-admin-toolbar', false);
    }

    public function test_author_cannot_clear_cache_via_toolbar_route(): void
    {
        $author = User::factory()->author()->create();

        $response = $this->actingAs($author)->post(route('frontend-admin-toolbar.clear-cache'));

        $response->assertForbidden();
    }

    public function test_inactive_admin_cannot_clear_cache_via_toolbar_route(): void
    {
        $admin = User::factory()->admin()->inactive()->create();

        $response = $this->actingAs($admin)->post(route('frontend-admin-toolbar.clear-cache'));

        $response->assertForbidden();
    }

    public function test_clear_cache_route_uses_auth_throttle_and_web_csrf_stack(): void
    {
        $route = $this->app['router']->getRoutes()->getByName('frontend-admin-toolbar.clear-cache');

        $this->assertNotNull($route);

        $middleware = $route->gatherMiddleware();

        $this->assertContains('web', $middleware);
        $this->assertContains('auth', $middleware);
        $this->assertContains('throttle:6,1', $middleware);
    }

    public function test_admin_can_clear_cache_and_audit_log_is_written(): void
    {
        $admin = User::factory()->admin()->create();

        $response = $this->actingAs($admin)->post(route('frontend-admin-toolbar.clear-cache'));

        $response->assertRedirect();
        $response->assertSessionHas('frontend_admin_toolbar_cache_cleared', true);

        $this->assertDatabaseHas('maintenance_action_logs', [
            'user_id' => $admin->getKey(),
            'action' => MaintenanceActionLog::ACTION_SITEMAP_CACHE,
        ]);

        $this->assertDatabaseHas('maintenance_action_logs', [
            'user_id' => $admin->getKey(),
            'action' => MaintenanceActionLog::ACTION_APPLICATION_CACHE,
        ]);
    }

    public function test_submissions_badge_reflects_unread_crm_count_for_admin(): void
    {
        $admin = User::factory()->admin()->create();

        \App\Models\ContactLead::query()->create([
            'name' => 'Toolbar Lead',
            'email' => 'toolbar-lead@example.com',
            'message' => 'Test',
            'is_read' => false,
        ]);

        $response = $this->actingAs($admin)->get('/');

        $response->assertOk();
        $response->assertSee('Submissions', false);
        $response->assertSee('lg-frontend-admin-toolbar__badge', false);
    }
}