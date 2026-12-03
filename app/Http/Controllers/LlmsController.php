<?php

namespace App\Http\Controllers;

use App\Services\CrawlerFilesService;
use Illuminate\Http\Response;

class LlmsController extends Controller
{
    public function __construct(
        protected CrawlerFilesService $crawlerFiles
    ) {}

    /**
     * Serve llms.txt — custom content overrides dynamic generation.
     */
    public function index(): Response
    {
        return response($this->crawlerFiles->llms(), 200, [
            'Content-Type' => 'text/markdown; charset=utf-8',
        ]);
    }
}