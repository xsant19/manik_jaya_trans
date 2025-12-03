<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\App;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        // No need for custom setlocale handling here
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // try {
        //     // Set the default locale
        //     $locale = config('app.locale', 'en');

        //     // Set the application locale
        //     App::setLocale($locale);

        //     // Set PHP's locale for date/time and number formatting
        //     if (function_exists('setlocale')) {
        //         setlocale(LC_TIME, $locale === 'id' ? 'id_ID.utf8' : 'en_US.utf8');
        //         setlocale(LC_NUMERIC, 'C'); // Use 'C' locale for numbers to prevent decimal point issues
        //     }
        // } catch (\Exception $e) {
        //     // Silently fail if there's an issue with locale settings
        //     if (function_exists('app') && app()->bound('log')) {
        //         app('log')->error('Error in AppServiceProvider boot: ' . $e->getMessage());
        //     }
        // }
    }
}
