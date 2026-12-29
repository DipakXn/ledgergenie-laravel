<?php

namespace Tests\Feature;

use App\Modules\Blog\Models\Article;
use App\Modules\CaseStudies\Models\CaseStudy;
use App\Modules\Common\Models\Category;
use App\Modules\Common\TaxonomyType;
use App\Enums\NewsletterList;
use App\Mail\NewsletterSubscriptionNotification;
use App\Mail\NewsletterWelcomeMail;
use App\Modules\Newsletter\Models\Subscriber;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Routing\Middleware\ThrottleRequests;
use Illuminate\Support\Facades\Queue;
use Illuminate\Support\Facades\URL;
use Illuminate\Validation\ValidationException;
use Tests\TestCase;

class CaseStudyTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutMiddleware(ThrottleRequests::class);
    }

    public function test_listing_shows_published_case_studies_and_hides_drafts(): void
    {
        $published = CaseStudy::factory()->published()->create([
            'title' => 'Published case study',
            'slug' => 'published-case-study',
            'excerpt' => 'A short excerpt.',
            'content' => '<p>Visible body.</p>',
        ]);

        CaseStudy::factory()->create([
            'title' => 'Hidden draft',
            'slug' => 'hidden-draft',
            'status' => 'draft',
        ]);

        $response = $this->get('/case-studies/');

        $response->assertOk();
        $response->assertSee($published->title);
        $response->assertSee('A short excerpt.');
        $response->assertDontSee('Hidden draft');
        $response->assertSee('property="og:type" content="website"', false);
        $response->assertSee('name="robots" content="index, follow', false);
    }

    public function test_single_page_renders_published_case_study_and_draft_returns_not_found(): void
    {
        CaseStudy::factory()->published()->create([
            'title' => 'Live case study',
            'slug' => 'live-case-study',
            'content' => '<p>Case study body.</p>',
        ]);

        CaseStudy::factory()->create([
            'title' => 'Draft case study',
            'slug' => 'draft-case-study',
            'status' => 'draft',
        ]);

        $this->get('/case-study/live-case-study/')->assertOk()->assertSee('Case study body.');
        $this->get('/case-study/draft-case-study/')->assertNotFound();
    }

    public function test_filtered_listing_uses_noindex(): void
    {
        CaseStudy::factory()->published()->create([
            'title' => 'Filterable study',
            'slug' => 'filterable-study',
        ]);

        $this->get('/case-studies/?q=filterable')
            ->assertOk()
            ->assertSee('name="robots" content="noindex, follow', false);
    }

    public function test_signed_preview_shows_draft(): void
    {
        CaseStudy::factory()->create([
            'title' => 'Preview draft',
            'slug' => 'preview-draft',
            'status' => 'draft',
            'content' => '<p>Draft preview body.</p>',
        ]);

        $url = URL::temporarySignedRoute('case-study.preview', now()->addHour(), ['slug' => 'preview-draft']);
        $parts = parse_url($url);

        $this->get($parts['path'].'?'.$parts['query'])->assertOk()->assertSee('Draft preview body.');
        $this->get('/case-study/preview-draft/preview/')->assertForbidden();
    }

    public function test_case_study_category_cannot_attach_to_blog_post(): void
    {
        $category = Category::factory()->create([
            'type' => TaxonomyType::CASE_STUDY,
            'name' => 'Client wins',
            'slug' => 'client-wins',
        ]);

        $article = Article::factory()->create();

        $this->expectException(ValidationException::class);

        $article->categories()->attach($category);
    }

    public function test_blog_category_cannot_attach_to_case_study(): void
    {
        $category = Category::factory()->create([
            'type' => TaxonomyType::BLOG,
            'name' => 'Automation',
            'slug' => 'automation',
        ]);

        $caseStudy = CaseStudy::factory()->create();

        $this->expectException(ValidationException::class);

        $caseStudy->categories()->attach($category);
    }

    public function test_archive_includes_newsletter_form(): void
    {
        $response = $this->get('/case-studies/');

        $response->assertOk();
        $response->assertSee('id="case-study-newsletter"', false);
        $response->assertSee('Subscribe Free');
        $response->assertSee('The Autonomous Ledger Digest');
    }

    public function test_newsletter_subscribe_from_case_studies_archive_returns_to_case_study_anchor(): void
    {
        config(['mail.admin_address' => 'admin@example.com']);
        Queue::fake();

        $response = $this->from('/case-studies/')
            ->post('/blogs/subscribe/', ['email' => 'reader@firm.com']);

        $response->assertRedirect();
        $this->assertStringEndsWith('/case-studies/#case-study-newsletter', (string) $response->headers->get('Location'));
        $response->assertSessionHas('newsletter_status');

        $this->assertDatabaseHas('subscribers', [
            'email' => 'reader@firm.com',
            'is_active' => true,
            'newsletter_list' => NewsletterList::CaseStudy->value,
        ]);
        $this->assertSame(1, Subscriber::query()->count());

        $subscriber = Subscriber::query()->where('email', 'reader@firm.com')->firstOrFail();
        $welcomeMail = new NewsletterWelcomeMail($subscriber);
        $welcomeHtml = $welcomeMail->render();
        $this->assertSame("You're subscribed to LedgerGenie Case Studies", $welcomeMail->envelope()->subject);
        $this->assertStringContainsString('case study updates', strtolower($welcomeHtml));
        $this->assertStringContainsString('customer stories', strtolower($welcomeHtml));

        $adminMail = new NewsletterSubscriptionNotification($subscriber);
        $adminHtml = $adminMail->render();
        $this->assertStringContainsString('New case study newsletter subscription', $adminMail->envelope()->subject);
        $this->assertStringContainsString('case study digest', strtolower($adminHtml));
    }
}