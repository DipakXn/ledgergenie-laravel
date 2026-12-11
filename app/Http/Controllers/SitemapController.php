<?php

namespace App\Http\Controllers;

use App\Services\CrawlerFilesService;
use Illuminate\Http\Response;

class SitemapController extends Controller
{
    public function __construct(
        protected CrawlerFilesService $crawlerFiles
    ) {}

    /**
     * Serve sitemap.xml — custom content overrides dynamic generation.
     */
    public function index(): Response
    {
        $content = $this->crawlerFiles->sitemap();

        if ($content === null) {
            abort(404);
        }

        return response($content, 200, [
            'Content-Type' => 'application/xml; charset=utf-8',
        ]);
    }

    /**
     * Serve per-type sitemaps (page-sitemap.xml, post-sitemap.xml, custom-sitemap.xml).
     */
    public function segment(string $type): Response
    {
        $typeKey = match ($type) {
            'case-study' => 'case_study',
            default => $type,
        };

        $content = $this->crawlerFiles->sitemapSegment($typeKey);

        if ($content === null) {
            abort(404);
        }

        return response($content, 200, [
            'Content-Type' => 'application/xml; charset=utf-8',
        ]);
    }
}