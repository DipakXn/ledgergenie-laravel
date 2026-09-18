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
        return response($this->crawlerFiles->sitemap(), 200, [
            'Content-Type' => 'application/xml; charset=utf-8',
        ]);
    }
}
