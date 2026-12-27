<?php

namespace App\Providers;

use App\Models\User;
use App\Services\ChoirSettings;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Str;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Paginator::useBootstrapFive();

        ResetPassword::createUrlUsing(
            fn (User $user, string $token): string => route('admin.password.reset', [
                'token' => $token,
                'email' => $user->email,
            ]),
        );

        app(ChoirSettings::class)->apply();

        RateLimiter::for('admin-login', function (Request $request): Limit {
            $email = Str::lower((string) $request->input('email'));

            return Limit::perMinute(5)->by(Str::transliterate($email.'|'.$request->ip()));
        });

        RateLimiter::for('public-contact', function (Request $request): Limit {
            return Limit::perHour(5)->by($request->ip());
        });

        RateLimiter::for('public-application', function (Request $request): Limit {
            return Limit::perHour(5)->by($request->ip());
        });
    }
}
