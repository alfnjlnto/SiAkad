<?php

namespace App\Providers;

use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;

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
        // Prevent HTTPS mixed content when running behind an SSL-terminating reverse proxy
        $isHttpsProxy = ! $this->app->runningInConsole()
            && request()->header('X-Forwarded-Proto') === 'https';

        if (
            $this->app->environment('production')
            || str_starts_with((string) config('app.url'), 'https://')
            || $isHttpsProxy
        ) {
            URL::forceScheme('https');
        }
    }
}
