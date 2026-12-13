<?php

namespace App\Providers;

use App\Enums\RegistrationStatus;
use App\Models\MemberRegistration;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Str;
use Illuminate\View\View as BladeView;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Paginator::defaultView('admin.components.pagination');
        Paginator::defaultSimpleView('admin.components.pagination');

        View::composer('admin.layouts.app', function (BladeView $view): void {
            $view->with(
                'unreadRegistrationCount',
                MemberRegistration::query()->where('status', RegistrationStatus::Unread)->count()
            );
        });

        RateLimiter::for('admin-login', function (Request $request): Limit {
            $username = Str::lower((string) $request->input('username', 'guest'));

            return Limit::perMinute(5)->by($username.'|'.$request->ip());
        });

        RateLimiter::for('member-registration', function (Request $request): Limit {
            return Limit::perMinute(5)->by((string) $request->ip());
        });

        RateLimiter::for('sermon-engagement', function (Request $request): Limit {
            return Limit::perMinute(60)->by((string) $request->ip());
        });
    }
}
