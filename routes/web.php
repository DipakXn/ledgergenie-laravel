<?php

use App\Http\Controllers\BookDemoController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\FrontendAdminToolbarController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\LlmsController;
use App\Http\Controllers\RobotsController;
use App\Http\Controllers\SignInController;
use App\Http\Controllers\SitemapController;
use App\Modules\Blog\Http\Controllers\BlogController;
use App\Modules\CaseStudies\Http\Controllers\CaseStudyController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes — LedgerGenie Marketing Site
|--------------------------------------------------------------------------
*/

// Crawler files — custom admin/public content overrides dynamic generation
Route::get('/sitemap.xml', [SitemapController::class, 'index'])->name('sitemap');
Route::get('/{type}-sitemap.xml', [SitemapController::class, 'segment'])
    ->where('type', 'page|post|custom|case_study|case-study')
    ->name('sitemap.segment');
Route::get('/robots.txt', [RobotsController::class, 'index'])->name('robots');
Route::get('/llms.txt', [LlmsController::class, 'index'])->name('llms');

// Core public pages routed dynamically but maintaining backwards-compatible route names
Route::get('/', [PageController::class, 'show'])->name('home');
Route::get('/pricing/', [PageController::class, 'show'])->name('pricing');
Route::get('/why-us/', [PageController::class, 'show'])->name('why-us');
Route::get('/contact-us/', [ContactController::class, 'index'])->name('contact');
Route::get('/privacy-policy/', [PageController::class, 'show'])->name('privacy');
Route::get('/terms-and-conditions/', [PageController::class, 'show'])->name('terms');

// Rate-limited sign-in plan lookup (server-side proxy to LedgerGenie API)
Route::middleware('throttle:30,1')->group(function () {
    Route::get('/sign-in/plans/', [SignInController::class, 'plans'])->name('sign-in.plans');
    Route::get('/book-demo/calendly-token/', [BookDemoController::class, 'calendlyToken'])->name('book-demo.calendly-token');
});

// Rate-limited form submission endpoints to prevent spam & DDoS attacks
Route::middleware('throttle:5,1')->group(function () {
    Route::post('/contact-us/', [ContactController::class, 'store'])->name('contact.store');
    Route::post('/sign-in/', [SignInController::class, 'store'])->name('sign-in.store');
    Route::post('/book-demo/', [BookDemoController::class, 'store'])->name('book-demo.store');
    Route::post('/book-demo/calendly/', [BookDemoController::class, 'storeFromCalendly'])->name('book-demo.calendly');
    Route::post('/blogs/subscribe/', [BlogController::class, 'subscribe'])->name('blogs.subscribe');
});

Route::post('/frontend-admin-toolbar/clear-cache/', [FrontendAdminToolbarController::class, 'clearCache'])
    ->middleware(['auth', 'throttle:6,1'])
    ->name('frontend-admin-toolbar.clear-cache');

Route::get('/blogs/', [BlogController::class, 'index'])->name('blogs.index');
Route::get('/blog/{slug}/preview/', [BlogController::class, 'preview'])
    ->where('slug', '[a-z0-9]+(?:-[a-z0-9]+)*')
    ->middleware('signed')
    ->name('blog.preview');
Route::get('/blog/{slug}/', [BlogController::class, 'show'])
    ->where('slug', '[a-z0-9]+(?:-[a-z0-9]+)*')
    ->name('blog.show');

Route::get('/case-studies/', [CaseStudyController::class, 'index'])->name('case-studies.index');
Route::get('/case-study/{slug}/preview/', [CaseStudyController::class, 'preview'])
    ->where('slug', '[a-z0-9]+(?:-[a-z0-9]+)*')
    ->middleware('signed')
    ->name('case-study.preview');
Route::get('/case-study/{slug}/', [CaseStudyController::class, 'show'])
    ->where('slug', '[a-z0-9]+(?:-[a-z0-9]+)*')
    ->name('case-study.show');

// Fallback catch-all route for any new CMS pages created via Filament
Route::get('/{slug}/', [PageController::class, 'show'])
    ->where('slug', '.*')
    ->name('page.show');
