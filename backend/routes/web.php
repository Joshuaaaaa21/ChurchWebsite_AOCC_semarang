<?php

use App\Http\Controllers\PublicSite\ArtikelController;
use App\Http\Controllers\PublicSite\EventFeedController;
use App\Http\Controllers\PublicSite\HomeController;
use App\Http\Controllers\PublicSite\MediaController;
use App\Http\Controllers\PublicSite\MemberRegistrationController;
use App\Http\Controllers\PublicSite\SermonFeedController;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\PreventRequestForgery;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\Support\Facades\Route;
use Illuminate\View\Middleware\ShareErrorsFromSession;

// Public pages
Route::get('/', HomeController::class)->name('home');
Route::get('/artikel', ArtikelController::class)->name('artikel');
Route::redirect('/artikel.html', '/artikel', 301);

// Stateless public JSON feeds (avoid unnecessary session overhead on feed reads)
Route::withoutMiddleware([
    EncryptCookies::class,
    AddQueuedCookiesToResponse::class,
    StartSession::class,
    ShareErrorsFromSession::class,
    PreventRequestForgery::class,
])->group(function (): void {
    Route::get('/sermons', SermonFeedController::class)->name('sermons.feed');
    Route::get('/events', EventFeedController::class)->name('events.feed');
    Route::get('/media/{path}', MediaController::class)
        ->where('path', 'uploads/.*')
        ->name('media.serve');
});

// Public member registration submission
Route::post('/member-registrations', [MemberRegistrationController::class, 'store'])
    ->middleware('throttle:member-registration')
    ->name('member-registrations.store');
