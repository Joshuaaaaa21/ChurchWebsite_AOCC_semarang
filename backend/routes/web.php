<?php

use App\Http\Controllers\Admin\AdminAuthController;
use App\Http\Controllers\Admin\ContactPersonController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\EventController as AdminEventController;
use App\Http\Controllers\Admin\GrowthGroupController;
use App\Http\Controllers\Admin\MemberRegistrationAdminController;
use App\Http\Controllers\Admin\PastorController;
use App\Http\Controllers\Admin\SermonController as AdminSermonController;
use App\Http\Controllers\Admin\SiteContentController;
use App\Http\Controllers\Admin\SocialLinkController;
use App\Http\Controllers\Admin\SystemMaintenanceController;
use App\Http\Controllers\Admin\WorshipCategoryController;
use App\Http\Controllers\Admin\WorshipContentController;
use App\Http\Controllers\PublicSite\AppAssetController;
use App\Http\Controllers\PublicSite\ArtikelController;
use App\Http\Controllers\PublicSite\EventFeedController;
use App\Http\Controllers\PublicSite\HomeController;
use App\Http\Controllers\PublicSite\MediaController;
use App\Http\Controllers\PublicSite\MemberRegistrationController;
use App\Http\Controllers\PublicSite\SermonEngagementController;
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
    Route::get('/app-assets/{path}', AppAssetController::class)
        ->where('path', '(css|js)/[a-zA-Z0-9._-]+')
        ->name('assets.serve');
});

// Public member registration submission
Route::post('/member-registrations', [MemberRegistrationController::class, 'store'])
    ->middleware('throttle:member-registration')
    ->name('member-registrations.store');

// Public sermon engagement (views & likes)
Route::post('/sermons/{sermon}/view', [SermonEngagementController::class, 'recordView'])
    ->middleware('throttle:sermon-engagement')
    ->name('sermons.view');
Route::post('/sermons/{sermon}/like', [SermonEngagementController::class, 'toggleLike'])
    ->middleware('throttle:sermon-engagement')
    ->name('sermons.like');

// Admin authentication
Route::prefix('admin')->name('admin.')->group(function (): void {
    Route::get('/login', [AdminAuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AdminAuthController::class, 'authenticate'])
        ->middleware('throttle:admin-login')
        ->name('authenticate');
    Route::post('/logout', [AdminAuthController::class, 'logout'])
        ->middleware('auth')
        ->name('logout');

    // Protected admin CMS routes
    Route::middleware(['auth', 'active_admin'])->group(function (): void {
        Route::get('/', DashboardController::class)->name('dashboard');
        Route::post('/system/migrate', [SystemMaintenanceController::class, 'migrate'])->name('system.migrate');
        Route::post('/system/test-mail', [SystemMaintenanceController::class, 'sendTestMail'])->name('system.test-mail');

        Route::get('/site-contents', [SiteContentController::class, 'index'])->name('site-contents.index');
        Route::get('/site-contents/{siteContent}/edit', [SiteContentController::class, 'edit'])->name('site-contents.edit');
        Route::put('/site-contents/{siteContent}', [SiteContentController::class, 'update'])->name('site-contents.update');

        Route::resource('pastors', PastorController::class)->except(['show']);
        Route::resource('contact-persons', ContactPersonController::class)->except(['show']);
        Route::resource('social-links', SocialLinkController::class)->except(['show']);
        Route::resource('worship-categories', WorshipCategoryController::class)->except(['show']);
        Route::resource('worship-contents', WorshipContentController::class)->except(['show']);
        Route::resource('growth-groups', GrowthGroupController::class)->except(['show']);
        Route::resource('sermons', AdminSermonController::class)->except(['show']);
        Route::resource('events', AdminEventController::class)->except(['show']);

        Route::get('/registrations', [MemberRegistrationAdminController::class, 'index'])->name('registrations.index');
        Route::get('/registrations/{registration}', [MemberRegistrationAdminController::class, 'show'])->name('registrations.show');
        Route::patch('/registrations/{registration}/status', [MemberRegistrationAdminController::class, 'updateStatus'])->name('registrations.status');
        Route::post('/registrations/{registration}/resend', [MemberRegistrationAdminController::class, 'resendEmail'])->name('registrations.resend');
    });
});
