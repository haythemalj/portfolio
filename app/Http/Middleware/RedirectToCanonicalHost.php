<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

/**
 * Sends visitors and search engines from the old Render address
 * (*.onrender.com) to the real domain set in APP_URL, with a permanent
 * redirect, so Google only ever sees one copy of the site.
 *
 * Does nothing when APP_URL itself is an onrender.com address, so a
 * Render-only deployment keeps working.
 */
class RedirectToCanonicalHost
{
    public function handle(Request $request, Closure $next)
    {
        $canonical = parse_url((string) config('app.url'), PHP_URL_HOST);
        $host = strtolower($request->getHost());

        if ($canonical
            && str_ends_with($host, '.onrender.com')
            && ! str_ends_with(strtolower($canonical), '.onrender.com')
            && in_array($request->method(), ['GET', 'HEAD'], true)
            && $request->path() !== 'up') {
            return redirect()->away(rtrim((string) config('app.url'), '/').$request->getRequestUri(), 301);
        }

        return $next($request);
    }
}
