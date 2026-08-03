<?php

namespace App\Http\Controllers;

use App\Models\Page;
use Illuminate\Http\Response;

class SitemapController extends Controller
{
    /**
     * Generate dynamic sitemap.xml for marketing pages and published CMS pages.
     */
    public function index(): Response
    {
        // Core static routes with priorities and change frequencies
        $staticUrls = [
            [
                'loc'        => url('/'),
                'lastmod'    => now()->toAtomString(),
                'changefreq' => 'daily',
                'priority'   => '1.0',
            ],
            [
                'loc'        => url('/pricing/'),
                'lastmod'    => now()->toAtomString(),
                'changefreq' => 'weekly',
                'priority'   => '0.9',
            ],
            [
                'loc'        => url('/why-us/'),
                'lastmod'    => now()->toAtomString(),
                'changefreq' => 'weekly',
                'priority'   => '0.8',
            ],
            [
                'loc'        => url('/contact-us/'),
                'lastmod'    => now()->toAtomString(),
                'changefreq' => 'monthly',
                'priority'   => '0.8',
            ],
            [
                'loc'        => url('/privacy-policy/'),
                'lastmod'    => now()->toAtomString(),
                'changefreq' => 'monthly',
                'priority'   => '0.5',
            ],
            [
                'loc'        => url('/terms-and-conditions/'),
                'lastmod'    => now()->toAtomString(),
                'changefreq' => 'monthly',
                'priority'   => '0.5',
            ],
        ];

        // Retrieve published dynamic CMS pages
        $dynamicPages = Page::published()
            ->whereNotIn('slug', ['/', 'home', 'pricing', 'why-us', 'contact-us', 'privacy-policy', 'terms-and-conditions'])
            ->get()
            ->map(function (Page $page) {
                return [
                    'loc'        => url('/' . ltrim($page->slug, '/') . '/'),
                    'lastmod'    => ($page->updated_at ?? $page->published_at ?? now())->toAtomString(),
                    'changefreq' => 'weekly',
                    'priority'   => '0.7',
                ];
            })
            ->toArray();

        $urls = array_merge($staticUrls, $dynamicPages);

        $content = view('sitemap', compact('urls'))->render();

        return response($content, 200, [
            'Content-Type' => 'application/xml; charset=utf-8',
        ]);
    }
}
