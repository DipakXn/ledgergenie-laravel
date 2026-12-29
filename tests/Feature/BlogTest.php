<?php

namespace Tests\Feature;

use App\Filament\Resources\ArticleResource\Pages\EditArticle;
use App\Filament\Resources\ArticleResource\Pages\ListArticles;
use App\Filament\Resources\SubscriberResource\Pages\ListSubscribers;
use App\Filament\Resources\SubscriberResource\Pages\ViewSubscriber;
use App\Jobs\Mail\SendOutboundMailJob;
use App\Mail\NewsletterSubscriptionNotification;
use App\Mail\NewsletterWelcomeMail;
use App\Models\Page;
use App\Models\User;
use App\Modules\Blog\Models\Article;
use App\Modules\Common\Models\Category;
use App\Modules\Common\Models\Tag;
use App\Modules\Common\TaxonomyType;
use App\Modules\Newsletter\Models\Subscriber;
use App\Support\Content\ContentBlocks;
use App\Support\RichText;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Request;
use Illuminate\Routing\Middleware\ThrottleRequests;
use Illuminate\Support\Facades\Queue;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\URL;
use Illuminate\Validation\ValidationException;
use Livewire\Livewire;
use Tests\TestCase;

class BlogTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutMiddleware(ThrottleRequests::class);
    }

    public function test_listing_shows_published_posts_and_hides_drafts_and_future_scheduled_posts(): void
    {
        $published = Article::factory()->published()->create([
            'title' => 'Published automation note',
            'slug' => 'published-automation-note',
            'excerpt' => 'A short excerpt for the card.',
            'content' => '<p>Visible body copy.</p>',
        ]);

        Article::factory()->create([
            'title' => 'Hidden draft note',
            'slug' => 'hidden-draft-note',
            'status' => 'draft',
            'content' => '<p>Draft body.</p>',
        ]);

        Article::factory()->create([
            'title' => 'Future scheduled note',
            'slug' => 'future-scheduled-note',
            'status' => 'scheduled',
            'published_at' => now()->addDay(),
            'content' => '<p>Future body.</p>',
        ]);

        $response = $this->get('/blogs/');

        $response->assertOk();
        $response->assertSee($published->title);
        $response->assertSee('A short excerpt for the card.');
        $response->assertDontSee('Hidden draft note');
        $response->assertDontSee('Future scheduled note');
        $this->assertSame(1, substr_count($response->getContent(), '<title>'));
        $response->assertSee('property="og:type" content="website"', false);
        $response->assertSee('rel="canonical"', false);
        $response->assertSee('name="robots" content="index, follow', false);
    }

    public function test_past_scheduled_post_is_public_and_keeps_scheduled_status(): void
    {
        $article = Article::factory()->create([
            'title' => 'Already live schedule',
            'slug' => 'already-live-schedule',
            'status' => 'scheduled',
            'published_at' => now()->subHour(),
            'excerpt' => 'Scheduled excerpt.',
            'content' => '<p>Scheduled body.</p>',
        ]);

        $this->get('/blogs/')->assertOk()->assertSee('Already live schedule');
        $this->get('/blog/already-live-schedule/')->assertOk()->assertSee('Scheduled body.');

        $this->assertSame('scheduled', $article->fresh()->status);
    }

    public function test_detail_page_renders_published_post_and_draft_returns_not_found(): void
    {
        Article::factory()->published()->create([
            'title' => 'Published automation note',
            'slug' => 'published-automation-note',
            'excerpt' => 'A short excerpt for the card.',
            'content' => '<p>Visible body copy.</p><script>alert(1)</script>',
            'author_name' => 'Avery Quinn',
        ]);

        Article::factory()->create([
            'title' => 'Hidden draft note',
            'slug' => 'hidden-draft-note',
            'status' => 'draft',
        ]);

        $stored = Article::query()->where('slug', 'published-automation-note')->first();
        $this->assertNotNull($stored);
        $storedContent = json_encode($stored->content);
        $this->assertStringNotContainsString('<script>', (string) $storedContent);
        $this->assertStringNotContainsString('html_code', (string) $storedContent);
        $this->assertStringContainsString('Visible body copy.', (string) $storedContent);

        $response = $this->get('/blog/published-automation-note/');

        $response->assertOk();
        $response->assertSee('Published automation note');
        $response->assertSee('Visible body copy.');
        $response->assertSee('Avery Quinn');
        $response->assertDontSee('alert(1)', false);
        $this->assertSame(1, substr_count($response->getContent(), '<title>'));
        $response->assertSee('property="og:type" content="article"', false);
        $response->assertSee('property="article:published_time"', false);
        $response->assertSee('BlogPosting', false);
        $response->assertSee('rel="canonical"', false);

        $this->get('/blog/hidden-draft-note/')->assertNotFound();
    }

    public function test_listing_without_trailing_slash_redirects(): void
    {
        $this->get('/blogs')->assertRedirect('/blogs/')->assertStatus(301);
    }

    public function test_sitemap_includes_listing_and_published_posts_only(): void
    {
        Article::factory()->published()->create([
            'title' => 'Indexed post',
            'slug' => 'indexed-post',
            'content' => '<p>Indexed.</p>',
        ]);

        Article::factory()->published()->create([
            'title' => 'Hidden from crawlers',
            'slug' => 'hidden-from-crawlers',
            'content' => '<p>Hidden.</p>',
            'robots_meta' => 'noindex, follow',
        ]);

        Article::factory()->create([
            'title' => 'Draft post',
            'slug' => 'draft-post',
            'status' => 'draft',
            'content' => '<p>Draft.</p>',
        ]);

        $response = $this->get('/sitemap.xml');

        $response->assertOk();
        $response->assertSee('/blogs/', false);
        $response->assertSee('/blog/indexed-post/', false);
        $response->assertDontSee('/blog/hidden-from-crawlers/', false);
        $response->assertDontSee('/blog/draft-post/', false);
    }

    public function test_duplicate_slug_is_rejected(): void
    {
        Article::factory()->create([
            'title' => 'First post',
            'slug' => 'same-slug',
            'slug_is_locked' => true,
        ]);

        $this->expectException(ValidationException::class);

        Article::factory()->create([
            'title' => 'Second post',
            'slug' => 'same-slug',
            'slug_is_locked' => true,
        ]);
    }

    public function test_signed_preview_shows_draft_and_unsigned_preview_is_private(): void
    {
        Article::factory()->create([
            'title' => 'Draft preview post',
            'slug' => 'draft-preview-post',
            'status' => 'draft',
            'content' => '<p>Draft only body.</p>',
        ]);

        $url = URL::temporarySignedRoute('blog.preview', now()->addHour(), ['slug' => 'draft-preview-post']);
        $parts = parse_url($url);

        $signed = $this->get($parts['path'].'?'.$parts['query']);
        $signed->assertOk();
        $signed->assertSee('Draft only body.');
        $signed->assertSee('noindex, nofollow', false);
        $this->assertMatchesRegularExpression('/private/', (string) $signed->headers->get('Cache-Control'));
        $this->assertMatchesRegularExpression('/no-store/', (string) $signed->headers->get('Cache-Control'));
        $this->assertDoesNotMatchRegularExpression('/public/', (string) $signed->headers->get('Cache-Control'));

        $unsigned = $this->get('/blog/draft-preview-post/preview/');
        $unsigned->assertForbidden();
        $this->assertMatchesRegularExpression('/private/', (string) $unsigned->headers->get('Cache-Control'));
        $this->assertMatchesRegularExpression('/no-store/', (string) $unsigned->headers->get('Cache-Control'));
        $this->assertDoesNotMatchRegularExpression('/public/', (string) $unsigned->headers->get('Cache-Control'));
    }

    public function test_blog_detail_route_is_not_handled_by_the_page_catch_all(): void
    {
        Article::factory()->published()->create([
            'title' => 'Published automation note',
            'slug' => 'published-automation-note',
            'content' => '<p>Visible body copy.</p>',
        ]);

        $matched = Route::getRoutes()->match(Request::create('/blog/published-automation-note/', 'GET'));

        $this->assertSame('blog.show', $matched->getName());
        $this->get('/blog/published-automation-note/')->assertOk()->assertSee('Visible body copy.');
    }

    public function test_category_query_limits_the_listing_and_unknown_filters_do_not(): void
    {
        $automation = Category::query()->create([
            'name' => 'Automation',
            'slug' => 'automation',
        ]);
        $payroll = Category::query()->create([
            'name' => 'Payroll',
            'slug' => 'payroll',
        ]);

        $included = Article::factory()->published()->create([
            'title' => 'In automation',
            'slug' => 'in-automation',
            'content' => '<p>Automation body.</p>',
        ]);
        $excluded = Article::factory()->published()->create([
            'title' => 'In payroll',
            'slug' => 'in-payroll',
            'content' => '<p>Payroll body.</p>',
        ]);

        $included->categories()->attach($automation);
        $excluded->categories()->attach($payroll);

        $filtered = $this->get('/blogs/?category=automation');
        $filtered->assertOk();
        $filtered->assertSee('In automation');
        $filtered->assertDontSee('In payroll');
        $filtered->assertSee('name="robots" content="noindex, follow', false);

        $unknown = $this->get('/blogs/?category=missing-category');
        $unknown->assertOk();
        $unknown->assertSee('In automation');
        $unknown->assertSee('In payroll');
        $unknown->assertSee('name="robots" content="index, follow', false);
    }

    public function test_published_post_keeps_existing_content_when_other_fields_change(): void
    {
        $user = User::factory()->create(['role' => 'admin']);

        $article = Article::factory()->published()->create([
            'title' => 'Published automation note',
            'slug' => 'published-automation-note',
            'excerpt' => 'Original excerpt.',
            'content' => '<p>Visible body copy.</p>',
            'template' => 'post',
        ]);

        $editor = Livewire::actingAs($user)
            ->test(EditArticle::class, ['record' => $article->getKey()]);

        $this->assertFalse(
            ContentBlocks::isBlank($editor->get('data.content')),
            'Saved content was not loaded into the editor. State: '.json_encode($editor->get('data.content'))
        );

        $editor
            ->assertDontSee('Unpublish')
            ->set('data.excerpt', 'Updated excerpt.')
            ->call('save')
            ->assertHasNoFormErrors();

        $article->refresh();

        $this->assertSame('Updated excerpt.', $article->excerpt);
        $this->assertStringContainsString('Visible body copy.', (string) json_encode($article->content));
        $this->assertSame('post', $article->template);

        Livewire::actingAs($user)
            ->test(ListArticles::class)
            ->assertDontSee('Unpublish');
    }

    public function test_rich_text_treats_the_editor_document_as_existing_content(): void
    {
        $document = [
            'type' => 'doc',
            'content' => [
                [
                    'type' => 'paragraph',
                    'content' => [
                        ['type' => 'text', 'text' => 'Visible body copy.'],
                    ],
                ],
            ],
        ];

        $this->assertFalse(RichText::isBlank($document));
        $this->assertSame('Visible body copy.', RichText::plainText($document));
        $this->assertTrue(RichText::isBlank(['type' => 'doc', 'content' => [['type' => 'paragraph']]]));
        $this->assertFalse(RichText::isBlank('<p>Visible body copy.</p>'));
        $this->assertTrue(RichText::isBlank('<p><br></p>'));
    }

    public function test_page_slugs_reserved_for_the_blog_are_rejected(): void
    {
        $this->expectException(ValidationException::class);

        Page::query()->create([
            'title' => 'Blog',
            'slug' => 'blog',
            'status' => 'draft',
        ]);
    }

    public function test_search_matches_title_excerpt_and_author_and_is_not_indexed(): void
    {
        $author = User::factory()->create(['name' => 'Priya Nair']);

        Article::factory()->published()->create([
            'title' => 'Neural reconciliation guide',
            'slug' => 'neural-reconciliation-guide',
            'excerpt' => 'Bank feed notes.',
            'author_name' => 'Ananya Rao',
        ]);
        Article::factory()->published()->create([
            'title' => 'User byline post',
            'slug' => 'user-byline-post',
            'excerpt' => 'A different summary.',
            'author_name' => null,
            'author_id' => $author->id,
        ]);
        Article::factory()->published()->create([
            'title' => 'Payroll calendar',
            'slug' => 'payroll-calendar',
            'excerpt' => 'Deadline checklist.',
            'author_name' => 'Other Person',
        ]);

        $byTitle = $this->get('/blogs/?q=Neural');
        $byTitle->assertOk();
        $byTitle->assertSee('Neural reconciliation guide');
        $byTitle->assertDontSee('Payroll calendar');
        $byTitle->assertDontSee('User byline post');
        $byTitle->assertSee('name="robots" content="noindex, follow', false);

        $byAuthor = $this->get('/blogs/?q=Priya');
        $byAuthor->assertOk();
        $byAuthor->assertSee('User byline post');
        $byAuthor->assertDontSee('Payroll calendar');

        $this->get('/blogs/?q=')
            ->assertOk()
            ->assertSee('name="robots" content="index, follow', false);
    }

    public function test_featured_article_is_kept_out_of_the_grid_until_a_filter_is_applied(): void
    {
        Article::factory()->published()->create([
            'title' => 'Oldest grid note',
            'slug' => 'oldest-grid-note',
            'published_at' => now()->subDays(8),
        ]);

        foreach (range(1, 6) as $index) {
            Article::factory()->published()->create([
                'title' => "Middle note {$index}",
                'slug' => "middle-note-{$index}",
                'published_at' => now()->subDays(7 - $index),
            ]);
        }

        Article::factory()->published()->create([
            'title' => 'Newest featured note',
            'slug' => 'newest-featured-note',
            'published_at' => now()->subHour(),
        ]);

        $page = $this->get('/blogs/');
        $page->assertOk();
        $page->assertSee('Newest featured note');
        $page->assertSee('Middle note 1');
        $page->assertDontSee('Oldest grid note');
        $this->assertSame(1, substr_count($page->getContent(), '/blog/newest-featured-note/'));

        $next = $this->get('/blogs/?page=2');
        $next->assertOk();
        $next->assertSee('Newest featured note');
        $next->assertSee('Oldest grid note');
        $this->assertSame(1, substr_count($next->getContent(), '/blog/newest-featured-note/'));
    }

    public function test_category_pills_count_published_posts(): void
    {
        $automation = Category::query()->create([
            'name' => 'Automation',
            'slug' => 'automation',
        ]);
        Category::query()->create([
            'name' => 'Unused Category',
            'slug' => 'unused-category',
        ]);

        $article = Article::factory()->published()->create([
            'title' => 'Counted automation post',
            'slug' => 'counted-automation-post',
        ]);
        $article->categories()->attach($automation);

        $response = $this->get('/blogs/');

        $response->assertOk();
        $response->assertSee('All Posts');
        $response->assertSee('Automation (1)');
        $response->assertDontSee('Unused Category');
    }

    public function test_newsletter_subscribe_stores_an_email_and_refreshes_a_repeat(): void
    {
        config(['mail.admin_address' => 'admin@example.com']);
        Queue::fake();

        $created = $this->from('/blogs/')
            ->post('/blogs/subscribe/', ['email' => 'Ada@Firm.com']);

        $created->assertRedirect();
        $this->assertStringEndsWith('/blogs/#blog-newsletter', (string) $created->headers->get('Location'));
        $created->assertSessionHas('newsletter_status');

        $this->assertDatabaseHas('subscribers', [
            'email' => 'ada@firm.com',
            'is_active' => true,
            'newsletter_list' => 'blog',
        ]);

        $subscriber = Subscriber::query()->where('email', 'ada@firm.com')->firstOrFail();
        $welcomeHtml = (new NewsletterWelcomeMail($subscriber))->render();
        $this->assertStringContainsString('ada@firm.com', (new NewsletterSubscriptionNotification($subscriber))->render());
        $this->assertStringContainsString('ada@firm.com', $welcomeHtml);
        $this->assertStringContainsString('Subscribe Successfully!', $welcomeHtml);
        $this->assertStringContainsString('We will email you when new posts and updates are published.', $welcomeHtml);
        $this->assertSame("You're subscribed to the LedgerGenie Blog", (new NewsletterWelcomeMail($subscriber))->envelope()->subject);
        $this->assertStringContainsString('LedgerGenie Blog', $welcomeHtml);
        $this->assertStringContainsString('New blog newsletter subscription', (new NewsletterSubscriptionNotification($subscriber))->envelope()->subject);
        $this->assertStringNotContainsString("You're on the list", $welcomeHtml);
        $this->assertStringNotContainsString('bookkeeping automation', $welcomeHtml);

        Queue::assertPushed(SendOutboundMailJob::class, function (SendOutboundMailJob $job): bool {
            return $job->mailable instanceof NewsletterSubscriptionNotification
                && $job->mailable->subscriber->email === 'ada@firm.com';
        });
        Queue::assertPushed(SendOutboundMailJob::class, function (SendOutboundMailJob $job): bool {
            return $job->mailable instanceof NewsletterWelcomeMail
                && $job->to === 'ada@firm.com';
        });

        $repeat = $this->from('/blogs/')
            ->post('/blogs/subscribe/', ['email' => 'ada@firm.com']);

        $repeat->assertRedirect();
        $this->assertStringEndsWith('/blogs/#blog-newsletter', (string) $repeat->headers->get('Location'));
        $repeat->assertSessionHas('newsletter_status', 'This email address is already subscribed to our newsletter.');

        $this->assertSame(1, Subscriber::query()->count());
        Queue::assertPushed(SendOutboundMailJob::class, 2);
    }

    public function test_newsletter_subscribe_rejects_honeypot_submissions(): void
    {
        Queue::fake();

        $response = $this->from('/blogs/')
            ->post('/blogs/subscribe/', [
                'email' => 'bot@example.com',
                'website' => 'https://spam.example',
            ]);

        $response->assertRedirect();
        $response->assertSessionHasErrors('website');
        $this->assertSame(0, Subscriber::query()->count());
        Queue::assertNothingPushed();
    }

    public function test_newsletter_subscribe_rejects_an_invalid_email(): void
    {
        Queue::fake();

        $invalid = $this->from('/blogs/')
            ->post('/blogs/subscribe/', ['email' => 'not-an-email']);

        $invalid->assertRedirect();
        $this->assertStringEndsWith('/blogs/#blog-newsletter', (string) $invalid->headers->get('Location'));
        $invalid->assertSessionHasErrors('email');

        $this->assertSame(0, Subscriber::query()->count());
        Queue::assertNothingPushed();
    }

    public function test_newsletter_subscribers_appear_in_the_cms_list(): void
    {
        $user = User::factory()->create(['role' => 'admin']);
        Subscriber::query()->create([
            'email' => 'reader@firm.com',
            'newsletter_list' => 'blog',
            'is_active' => true,
            'subscribed_at' => now(),
        ]);

        Livewire::actingAs($user)
            ->test(ListSubscribers::class)
            ->assertSuccessful()
            ->assertSee('Newsletter')
            ->assertSee('reader@firm.com')
            ->assertSee('Blog')
            ->assertSee('Active')
            ->assertSee('Unread');
    }

    public function test_viewing_a_newsletter_subscriber_marks_it_as_read(): void
    {
        $user = User::factory()->create(['role' => 'admin']);
        $subscriber = Subscriber::query()->create([
            'email' => 'reader@firm.com',
            'is_active' => true,
            'subscribed_at' => now(),
            'is_read' => false,
        ]);

        $this->assertFalse($subscriber->fresh()->is_read);

        Livewire::actingAs($user)
            ->test(ViewSubscriber::class, ['record' => $subscriber->getKey()])
            ->assertSuccessful();

        $this->assertTrue($subscriber->fresh()->is_read);
    }

    public function test_category_and_tag_links_stay_hidden_until_blog_posts_is_open(): void
    {
        $user = User::factory()->create(['role' => 'admin']);

        $pages = $this->actingAs($user)->get('/lg-admin/pages');

        $pages->assertOk();
        $pages->assertDontSee('/lg-admin/categories', false);
        $pages->assertDontSee('/lg-admin/tags', false);
    }

    public function test_category_and_tag_links_show_under_blog_posts(): void
    {
        $user = User::factory()->create(['role' => 'admin']);

        $posts = $this->actingAs($user)->get('/lg-admin/articles');

        $posts->assertOk();
        $posts->assertSee('/lg-admin/categories', false);
        $posts->assertSee('/lg-admin/tags', false);
    }

    public function test_blog_categories_and_tags_stay_separate_from_other_content_types(): void
    {
        $blogCategory = Category::query()->create([
            'type' => TaxonomyType::BLOG,
            'name' => 'Automation',
            'slug' => 'automation',
        ]);
        $ebookCategory = Category::query()->create([
            'type' => 'ebook',
            'name' => 'Automation',
            'slug' => 'automation',
        ]);
        Category::query()->create([
            'type' => 'ebook',
            'name' => 'Firm guides',
            'slug' => 'firm-guides',
        ]);
        $ebookTag = Tag::query()->create([
            'type' => 'ebook',
            'name' => 'Guides',
            'slug' => 'guides',
        ]);

        $post = Article::factory()->published()->create([
            'title' => 'In automation',
            'slug' => 'in-automation',
            'content' => '<p>Automation body.</p>',
        ]);
        $other = Article::factory()->published()->create([
            'title' => 'Other note',
            'slug' => 'other-note',
            'content' => '<p>Other body.</p>',
        ]);
        $post->categories()->attach($blogCategory);

        $filtered = $this->get('/blogs/?category=automation');
        $filtered->assertOk();
        $filtered->assertSee('In automation');
        $filtered->assertDontSee('Other note');

        $ebookFilter = $this->get('/blogs/?category=firm-guides');
        $ebookFilter->assertOk();
        $ebookFilter->assertSee('In automation');
        $ebookFilter->assertSee('Other note');
        $ebookFilter->assertSee('name="robots" content="index, follow', false);

        $this->assertTrue($post->categories->contains($blogCategory));
        $this->assertFalse($post->categories->contains($ebookCategory));

        try {
            $post->categories()->attach($ebookCategory);
            $this->fail('An ebook category was attached to a blog post.');
        } catch (ValidationException $exception) {
            $this->assertArrayHasKey('categories', $exception->errors());
        }

        try {
            $post->tags()->attach($ebookTag);
            $this->fail('An ebook tag was attached to a blog post.');
        } catch (ValidationException $exception) {
            $this->assertArrayHasKey('tags', $exception->errors());
        }
    }
}
