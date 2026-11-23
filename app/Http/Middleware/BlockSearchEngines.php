<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Test and staging sites ("Hide this site from search engines" in Site settings):
 * an X-Robots-Tag header on every response, so files, sitemaps and the admin are covered too.
 */
class BlockSearchEngines
{
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        if (setting('search_engines_blocked')) {
            $response->headers->set('X-Robots-Tag', 'noindex, nofollow');
        }

        return $response;
    }
}
