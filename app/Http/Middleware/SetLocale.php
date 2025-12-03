<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Route;

class SetLocale
{
    public function handle(Request $request, Closure $next)
    {
        try {
            // Get locale from route or default to 'id'
            $locale = $request->route('locale') ?? 'id';

            // Validate locale
            if (!in_array($locale, ['id', 'en'])) {
                $locale = 'id';
            }

            // Set Laravel's application locale
            App::setLocale($locale);

            // Set PHP's locale for date/time functions
            if (function_exists('setlocale')) {
                setlocale(LC_TIME, $locale === 'id' ? 'id_ID.utf8' : 'en_US.utf8');
                setlocale(LC_NUMERIC, 'C'); // Use 'C' locale for numbers
            }

        } catch (\Exception $e) {
            // Log the error but don't break the application
            if (function_exists('app') && app()->bound('log')) {
                app('log')->error('Error setting locale: ' . $e->getMessage());
            }
        }

        return $next($request);
    }
}
