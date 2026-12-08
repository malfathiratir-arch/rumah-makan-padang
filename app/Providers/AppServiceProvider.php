<?php

namespace App\Providers;

use App\Services\SettingsService;
use Carbon\Carbon;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(SettingsService::class);
    }

    public function boot(): void
    {
        Carbon::setLocale('id');

        if (! app()->runningInConsole() && (request()->header('x-forwarded-proto') === 'https' || app()->environment('production'))) {
            URL::forceScheme('https');
        }

        View::composer('*', function ($view): void {
            if (! $view->offsetExists('siteSettings')) {
                $settings = app(SettingsService::class);
                $view->with('siteSettings', $settings->all());
                $view->with('settingsService', $settings);
            }
        });
    }
}
