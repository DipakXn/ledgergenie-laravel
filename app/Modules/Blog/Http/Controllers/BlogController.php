<?php

namespace App\Modules\Blog\Http\Controllers;

use App\Enums\NewsletterList;
use App\Enums\NotificationKey;
use App\Http\Controllers\Controller;
use App\Http\Requests\SubscribeNewsletterRequest;
use App\Mail\NewsletterSubscriptionNotification;
use App\Mail\NewsletterWelcomeMail;
use App\Modules\Blog\Models\Article;
use App\Modules\Common\Models\Category;
use App\Modules\Common\Models\Tag;
use App\Modules\Newsletter\Models\Subscriber;
use App\Services\Mail\MailErrorSanitizer;
use App\Services\Mail\NotificationRecipientResolver;
use App\Services\Mail\OutboundMail;
use App\Support\BlogTemplates;
use App\Support\NewsletterArchiveRedirect;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Log;
use Throwable;

class BlogController extends Controller
{
    public function index(Request $request): View
    {
        $query = Article::query()
            ->published()
            ->forListing()
            ->with(['author', 'categories', 'media'])
            ->orderByDesc('published_at')
            ->orderByDesc('id');

        $filtered = false;
        $activeCategory = null;
        $activeTag = null;
        $category = $request->query('category');
        $tag = $request->query('tag');
        $search = $this->searchTerm($request->query('q'));

        if (is_string($category) && $category !== '' && Category::query()->forBlog()->where('slug', $category)->exists()) {
            $query->whereHas('categories', fn ($categories) => $categories->where('slug', $category));
            $filtered = true;
            $activeCategory = $category;
        }

        if (is_string($tag) && $tag !== '' && Tag::query()->forBlog()->where('slug', $tag)->exists()) {
            $query->whereHas('tags', fn ($tags) => $tags->where('slug', $tag));
            $filtered = true;
            $activeTag = $tag;
        }

        if ($search !== '') {
            $like = '%'.$search.'%';
            $query->where(function (Builder $matches) use ($like): void {
                $matches->where('title', 'like', $like)
                    ->orWhere('excerpt', 'like', $like)
                    ->orWhere('author_name', 'like', $like)
                    ->orWhereHas('author', fn (Builder $author) => $author->where('name', 'like', $like));
            });
            $filtered = true;
        }

        $featured = null;

        if (! $filtered) {
            $featured = (clone $query)->first();

            if ($featured) {
                $query->whereKeyNot($featured->getKey());
            }
        }

        $posts = $query->paginate(6)->withQueryString();
        $posts->withPath(route('blogs.index', absolute: false));

        $canonical = route('blogs.index');

        if (! $filtered && $posts->currentPage() > 1) {
            $canonical .= '?page='.$posts->currentPage();
        }

        $headLinks = [];

        if ($posts->previousPageUrl()) {
            $headLinks[] = ['rel' => 'prev', 'href' => $posts->previousPageUrl()];
        }

        if ($posts->nextPageUrl()) {
            $headLinks[] = ['rel' => 'next', 'href' => $posts->nextPageUrl()];
        }

        return BlogTemplates::renderListing([
            'posts' => $posts,
            'featured' => $featured,
            'categories' => $this->listingCategories(),
            'activeCategory' => $activeCategory,
            'activeTag' => $activeTag,
            'search' => $search,
            'filtered' => $filtered,
            'headLinks' => $headLinks,
            'seoOverrides' => [
                'title' => 'Blog | LedgerGenie',
                'description' => 'Insights on bookkeeping automation, accounting workflows, and how CPA firms and growing businesses use LedgerGenie.',
                'canonical' => $canonical,
                'og_type' => 'website',
                'robots' => $filtered ? 'noindex, follow' : 'index, follow',
            ],
        ]);
    }

    public function subscribe(SubscribeNewsletterRequest $request): RedirectResponse
    {
        $email = $request->validated('email');
        $newsletterList = NewsletterList::fromPreviousUrl();
        $existing = Subscriber::query()->where('email', $email)->first();

        if ($existing?->is_active) {
            if ($existing->newsletter_list !== $newsletterList) {
                $existing->newsletter_list = $newsletterList;
                $existing->save();
            }

            return redirect()->to($this->newsletterReturnUrl())
                ->with('newsletter_status', 'This email address is already subscribed to our newsletter.');
        }

        $reactivating = $existing !== null && ! $existing->is_active;

        $subscriber = $existing ?? new Subscriber(['email' => $email]);
        $subscriber->newsletter_list = $newsletterList;
        $subscriber->is_active = true;
        $subscriber->subscribed_at = now();
        if ($reactivating) {
            $subscriber->is_read = false;
        }
        $subscriber->save();

        $this->notifyNewsletterSubscription($subscriber);

        return redirect()->to($this->newsletterReturnUrl())
            ->with('newsletter_status', "You're subscribed. Watch your inbox for the next digest.");
    }

    protected function notifyNewsletterSubscription(Subscriber $subscriber): void
    {
        try {
            app(OutboundMail::class)->queue(
                app(NotificationRecipientResolver::class)->admin(NotificationKey::Newsletter),
                new NewsletterSubscriptionNotification($subscriber)
            );
        } catch (Throwable $e) {
            Log::error('NewsletterSubscriptionNotification mail failed', [
                'subscriber_id' => $subscriber->id,
                'error' => app(MailErrorSanitizer::class)->sanitize($e),
            ]);
        }

        try {
            app(OutboundMail::class)->queue(
                $subscriber->email,
                new NewsletterWelcomeMail($subscriber)
            );
        } catch (Throwable $e) {
            Log::error('NewsletterWelcomeMail mail failed', [
                'subscriber_id' => $subscriber->id,
                'error' => app(MailErrorSanitizer::class)->sanitize($e),
            ]);
        }
    }

    public function show(string $slug): View
    {
        $article = $this->articleQuery()->published()->where('slug', $slug)->firstOrFail();

        return $this->articleView($article, preview: false);
    }

    public function preview(string $slug): View
    {
        $article = $this->articleQuery()->where('slug', $slug)->firstOrFail();

        return $this->articleView($article, preview: true);
    }

    protected function searchTerm(mixed $value): string
    {
        if (! is_string($value)) {
            return '';
        }

        $term = trim(preg_replace('/\s+/', ' ', $value) ?? '');

        return mb_substr($term, 0, 200);
    }

    /**
     * @return Collection<int, Category>
     */
    protected function listingCategories()
    {
        return Category::query()
            ->forBlog()
            ->withCount(['articles as published_count' => fn (Builder $articles) => $articles->published()])
            ->orderBy('name')
            ->get()
            ->filter(fn (Category $category): bool => (int) $category->published_count > 0)
            ->values();
    }

    protected function newsletterReturnUrl(): string
    {
        return NewsletterArchiveRedirect::url();
    }

    protected function articleQuery(): Builder
    {
        return Article::query()->with(['author', 'categories', 'tags', 'media']);
    }

    protected function articleView(Article $article, bool $preview): View
    {
        $overrides = [
            'og_type' => 'article',
            'author' => $article->byline(),
            'twitter_label1' => 'Written by',
            'twitter_data1' => $article->byline(),
            'twitter_label2' => 'Time to read',
            'twitter_data2' => $article->readingTimeLabel(),
        ];

        if ($preview) {
            $overrides['robots'] = 'noindex, nofollow';
        }

        return BlogTemplates::render($article, [
            'article' => $article,
            'related' => $article->relatedPosts(),
            'seoable' => $article,
            'seoOverrides' => $overrides,
            'isPreview' => $preview,
            'shareUrl' => $article->canonical_url ?: $article->publicUrl(),
        ]);
    }
}
