<?php

use App\Http\Controllers\BookDemoController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\RobotsController;
use App\Http\Controllers\SignInController;
use App\Http\Controllers\SitemapController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes — LedgerGenie Marketing Site
|--------------------------------------------------------------------------
*/

// Crawler files — custom admin/public content overrides dynamic generation
Route::get('/sitemap.xml', [SitemapController::class, 'index'])->name('sitemap');
Route::get('/robots.txt', [RobotsController::class, 'index'])->name('robots');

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
});

// Rate-limited form submission endpoints to prevent spam & DDoS attacks
Route::middleware('throttle:5,1')->group(function () {
    Route::post('/contact-us/', [ContactController::class, 'store'])->name('contact.store');
    Route::post('/sign-in/', [SignInController::class, 'store'])->name('sign-in.store');
    Route::post('/sign-in/enterprise/', [SignInController::class, 'storeEnterprise'])->name('sign-in.enterprise');
    Route::post('/book-demo/', [BookDemoController::class, 'store'])->name('book-demo.store');
    Route::post('/book-demo/calendly/', [BookDemoController::class, 'storeFromCalendly'])->name('book-demo.calendly');
});

// Fallback catch-all route for any new CMS pages created via Filament
Route::get('/{slug}/', [PageController::class, 'show'])
    ->where('slug', '.*')
    ->name('page.show');

