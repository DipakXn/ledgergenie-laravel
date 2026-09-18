<?php

namespace App\Http\Controllers;

use App\Services\CrawlerFilesService;
use Illuminate\Http\Response;

class RobotsController extends Controller
{
    public function __construct(
        protected CrawlerFilesService $crawlerFiles
    ) {}

    /**
     * Serve robots.txt — custom content overrides dynamic generation.
     */
    public function index(): Response
    {
        return response($this->crawlerFiles->robots(), 200, [
            'Content-Type' => 'text/plain; charset=utf-8',
        ]);
    }
}
