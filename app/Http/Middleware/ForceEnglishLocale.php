<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;

/**
 * Default unprefixed pages always render in English for visitors and crawlers.
 * Language choice stays on the globe button (Google Translate), never on
 * Accept-Language, so Google does not index a French homepage.
 */
class ForceEnglishLocale
{
    public function handle(Request $request, Closure $next)
    {
        App::setLocale('en');

        $response = $next($request);

        if (method_exists($response, 'header')) {
            $response->header('Content-Language', 'en');
        }

        return $response;
    }
}
